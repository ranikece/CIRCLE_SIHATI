
var SESSION_KEY   = "sihati_user";
var SESSION_DURATION = 5 * 60 * 1000; 
var SESSION_EXPIRED_FLAG = "sihati_session_expired";


function sessionSave(email, username, role, id) {
  var data = {
    id:        id || null,
    email:     email,
    username:  username,
    role:      role || "user",
    loginTime: Date.now()
  };
  localStorage.setItem(SESSION_KEY, JSON.stringify(data));
}

function sessionGet() {
  var raw = localStorage.getItem(SESSION_KEY);
  if (!raw) return null;

  var user;
  try {
    user = JSON.parse(raw);
  } catch (err) {
    localStorage.removeItem(SESSION_KEY);
    return null;
  }
  if (Date.now() - user.loginTime > SESSION_DURATION) {
    localStorage.removeItem(SESSION_KEY);
    localStorage.setItem(SESSION_EXPIRED_FLAG, "1");
    return null;
  }
  return user;
}

function sessionClear() {
  localStorage.removeItem(SESSION_KEY);
}

function isLoggedIn() {
  return sessionGet() !== null;
}

function isAdmin() {
  var user = sessionGet();
  return !!(user && user.role === "admin");
}

function requireLogin() {
  if (!isLoggedIn()) {
    var expired = localStorage.getItem(SESSION_EXPIRED_FLAG) === "1";
    localStorage.removeItem(SESSION_EXPIRED_FLAG);
    localStorage.setItem("sihati_redirect", currentPage());
    window.location.href = "login.html" + (expired ? "?error=session_expired" : "");
    return false;
  }
  return true;
}

function requireAdmin() {
  if (!requireLogin()) return false;
  if (!isAdmin()) {
    showToast("Halaman ini khusus admin.");
    setTimeout(function() {
      window.location.href = "index.html";
    }, 800);
    return false;
  }
  return true;
}

function renderNavbar() {
  var authDiv = document.getElementById("nav-auth-area");
  if (!authDiv) return;

  var user = sessionGet();
  if (user) {
    var adminLink = user.role === "admin"
      ? '<a href="admin-dashboard.html" class="btn btn-solid btn-sm">Admin</a>'
      : '';

    authDiv.innerHTML =
      '<div class="nav-user">' +
        adminLink +
        '<span class="nav-username">Halo, ' + escapeText(user.username) + '</span>' +
        '<button class="btn btn-outline btn-sm" onclick="doLogout()">Keluar</button>' +
      '</div>';
  } else {
    authDiv.innerHTML =
      '<div class="nav-auth">' +
        '<a href="login.html" class="btn btn-outline">Masuk</a>' +
        '<a href="register.html" class="btn btn-solid">Daftar</a>' +
      '</div>';
  }
  updateMobileAuthItems();
}

function updateMobileAuthItems() {
  var navMenu = document.querySelector(".nav-menu");
  if (!navMenu) return;

  var logoutItem = navMenu.querySelector(".nav-logout");
  if (logoutItem) logoutItem.remove();
  var authItems = navMenu.querySelectorAll(".nav-auth-item");
  authItems.forEach(function(item) { item.remove(); });

  var user = sessionGet();
  if (user) {
    var logoutLi = document.createElement("li");
    logoutLi.className = "nav-logout";
    logoutLi.innerHTML = '<a href="#" class="nav-link" onclick="doLogout();return false;">Keluar</a>';
    navMenu.appendChild(logoutLi);
    return;
  }

  var loginLi = document.createElement("li");
  loginLi.className = "nav-auth-item";
  loginLi.innerHTML = '<a href="login.html" class="nav-link">Masuk</a>';
  var registerLi = document.createElement("li");
  registerLi.className = "nav-auth-item";
  registerLi.innerHTML = '<a href="register.html" class="nav-link">Daftar</a>';
  navMenu.appendChild(loginLi);
  navMenu.appendChild(registerLi);
}

function doLogout() {
  fetch("../../controller/auth/logout.php", {
    method: "POST",
    credentials: "same-origin"
  }).catch(function() {}).finally(function() {
    sessionClear();
    showToast("Kamu berhasil keluar.");
    setTimeout(function () {
      window.location.href = "index.html";
    }, 800);
  });
}
function goProtected(url) {
  if (isLoggedIn()) {
    window.location.href = url;
  } else {
    var expired = localStorage.getItem(SESSION_EXPIRED_FLAG) === "1";
    localStorage.removeItem(SESSION_EXPIRED_FLAG);
    localStorage.setItem("sihati_redirect", url);
    window.location.href = "login.html" + (expired ? "?error=session_expired" : "");
  }
}


function handleApiResponse(res) {
  return res.json().then(function(payload) {
    if (res.status === 401 || (payload && payload.session_expired)) {
      sessionClear();
      redirectToLogin("session_expired");
      throw payload || { message: "Session berakhir." };
    }
    if (!res.ok || !payload.success) throw payload;
    return payload;
  });
}

function apiPost(url, data) {
  return fetch(url, {
    method: "POST",
    credentials: "same-origin",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(data || {})
  }).then(handleApiResponse);
}

function showToast(msg) {
  var toast = document.getElementById("toast");
  if (!toast) return;
  toast.textContent = msg;
  toast.classList.add("show");
  setTimeout(function () {
    toast.classList.remove("show");
  }, 2800);
}

function setActiveNav() {
  var page = currentPage();
  var links = document.querySelectorAll(".nav-link");
  links.forEach(function (link) {
    var href = link.getAttribute("href") || "";
    if (href === page) {
      link.classList.add("active");
    } else {
      link.classList.remove("active");
    }
  });
}

function currentPage() {
  return window.location.pathname.split("/").pop() || "index.html";
}

function isProtectedPage() {
  return [
    "relaksasi.html",
    "ediary.html",
    "info-kegiatan.html",
    "kontak-darurat.html",
    "admin-dashboard.html"
  ].indexOf(currentPage()) >= 0;
}

function redirectToLogin(reason) {
  if (currentPage() === "login.html") return;

  localStorage.setItem("sihati_redirect", currentPage());
  window.location.href = "login.html" + (reason ? "?error=" + encodeURIComponent(reason) : "");
}

function escapeText(value) {
  return String(value == null ? "" : value)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
}

function refreshSessionFromServer() {
  if (!window.fetch) return;

  fetch("../../controller/auth/me.php", { credentials: "same-origin" })
    .then(function(res) {
      return res.json().then(function(payload) {
        return { ok: res.ok, status: res.status, payload: payload };
      }).catch(function() {
        return { ok: res.ok, status: res.status, payload: null };
      });
    })
    .then(function(result) {
      if (!result || !result.payload || !result.payload.success) return;

      var hadLocalSession = !!localStorage.getItem(SESSION_KEY);

      if (result.payload.authenticated && result.payload.user) {
        sessionSave(
          result.payload.user.email,
          result.payload.user.username,
          result.payload.user.role,
          result.payload.user.id
        );
      } else if (hadLocalSession) {
        sessionClear();
        if (isProtectedPage()) {
          redirectToLogin("session_expired");
          return;
        }
      }

      renderNavbar();
      setActiveNav();
    })
    .catch(function() {});
}

function initMobileNavToggle() {
  var nav = document.querySelector(".navbar");
  if (!nav) return;

  var button = document.createElement("button");
  button.className = "nav-toggle";
  button.type = "button";
  button.setAttribute("aria-label", "Buka menu");
  button.setAttribute("aria-expanded", "false");
  button.innerHTML = '<span></span>';

  button.addEventListener("click", function () {
    var isOpen = nav.classList.toggle("nav-open");
    button.classList.toggle("open", isOpen);
    button.setAttribute("aria-expanded", isOpen ? "true" : "false");
    var menu = nav.querySelector(".nav-menu");
    if (menu) menu.classList.toggle("open", isOpen);
  });

  nav.insertBefore(button, nav.querySelector(".nav-menu"));
}

document.addEventListener("click", function (event) {
  if (!event.target.closest(".nav-link")) return;
  var nav = document.querySelector(".navbar.nav-open");
  if (!nav) return;
  var button = nav.querySelector(".nav-toggle");
  nav.classList.remove("nav-open");
  if (button) {
    button.classList.remove("open");
    button.setAttribute("aria-expanded", "false");
  }
  var menu = nav.querySelector(".nav-menu");
  if (menu) menu.classList.remove("open");
});

document.addEventListener("DOMContentLoaded", function () {
  initMobileNavToggle();
  renderNavbar();
  setActiveNav();
  refreshSessionFromServer();
});
