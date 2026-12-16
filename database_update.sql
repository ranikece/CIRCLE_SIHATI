  -- Jalankan di database sihati_db
  CREATE TABLE IF NOT EXISTS diaries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    diary_date DATE NOT NULL,
    title VARCHAR(150) NOT NULL,
    content TEXT NOT NULL,
    mood VARCHAR(30) NOT NULL,
    mood_label VARCHAR(50) NOT NULL,
    content_hash CHAR(64) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_diaries_user_id (user_id),
    CONSTRAINT fk_diaries_user
      FOREIGN KEY (user_id) REFERENCES users(id)
      ON DELETE CASCADE
  );
