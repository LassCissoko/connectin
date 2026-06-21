-- CREATE DATABASE connectin;
USE connectin;

CREATE TABLE users (
  id         INTEGER      PRIMARY KEY NOT NULL AUTO_INCREMENT,
  firstname  VARCHAR(255) NOT NULL,
  lastname   VARCHAR(255) NOT NULL,
  email      VARCHAR(255) UNIQUE NOT NULL,
  avatar     VARCHAR(255) NULL,          -- photo de profil (chemin relatif storage/public)
  password   VARCHAR(255) NOT NULL,
  created_at DATETIME,
  updated_at DATETIME
);

CREATE TABLE posts (
  id         INTEGER  PRIMARY KEY NOT NULL AUTO_INCREMENT,
  user_id    INTEGER  NULL,              -- NULL si l'utilisateur a supprimé son compte (contenu gardé)
  content    TEXT     NOT NULL,
  image_path VARCHAR(255) NULL,          -- image optionnelle
  created_at DATETIME,
  updated_at DATETIME
);

CREATE TABLE comments (
  id         INTEGER  PRIMARY KEY NOT NULL AUTO_INCREMENT,
  user_id    INTEGER  NULL,              -- NULL si l'utilisateur a supprimé son compte (contenu gardé)
  post_id    INTEGER  NOT NULL,
  content    TEXT     NOT NULL,
  created_at DATETIME,
  updated_at DATETIME
);

CREATE TABLE post_likes (
  id         INTEGER  PRIMARY KEY NOT NULL AUTO_INCREMENT,
  user_id    INTEGER  NOT NULL,
  post_id    INTEGER  NOT NULL,
  created_at DATETIME,
  updated_at DATETIME,
  UNIQUE KEY unique_user_post_like (user_id, post_id)
);

CREATE TABLE comment_likes (
  id         INTEGER  PRIMARY KEY NOT NULL AUTO_INCREMENT,
  user_id    INTEGER  NOT NULL,
  comment_id INTEGER  NOT NULL,
  created_at DATETIME,
  updated_at DATETIME,
  UNIQUE KEY unique_user_comment_like (user_id, comment_id)
);

-- Clés étrangères
ALTER TABLE posts
  ADD CONSTRAINT fk_posts_users
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

ALTER TABLE comments
  ADD CONSTRAINT fk_comments_user
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  ADD CONSTRAINT fk_comments_posts
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE;

ALTER TABLE post_likes
  ADD CONSTRAINT fk_post_likes_user
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_post_likes_post
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE;

ALTER TABLE comment_likes
  ADD CONSTRAINT fk_comment_likes_user
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  ADD CONSTRAINT fk_comment_likes_comment
    FOREIGN KEY (comment_id) REFERENCES comments(id) ON DELETE CASCADE;

-- Table des tokens Sanctum
CREATE TABLE personal_access_tokens (
  id            BIGINT UNSIGNED  PRIMARY KEY NOT NULL AUTO_INCREMENT,
  tokenable_type VARCHAR(255)    NOT NULL,
  tokenable_id  BIGINT UNSIGNED  NOT NULL,
  name          VARCHAR(255)     NOT NULL,
  token         VARCHAR(64)      NOT NULL UNIQUE,
  abilities     TEXT             NULL,
  last_used_at  TIMESTAMP        NULL,
  expires_at    TIMESTAMP        NULL,
  created_at    TIMESTAMP        NULL,
  updated_at    TIMESTAMP        NULL,
  INDEX personal_access_tokens_tokenable_type_tokenable_id_index (tokenable_type, tokenable_id)
);
