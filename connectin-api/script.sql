CREATE DATABASE connectin;
USE connectin;
CREATE TABLE users (
  id integer PRIMARY KEY NOT NULL AUTO_INCREMENT,
  firstname varchar(255) NOT NULL,
  lastname varchar(255) NOT NULL,
  mail varchar(255) UNIQUE NOT NULL,
  password varchar(255) NOT NULL,
  created_at datetime,
  updated_at datetime
);

CREATE TABLE posts (
  id integer PRIMARY KEY NOT NULL AUTO_INCREMENT,
  user_id integer NOT NULL,
  content text,
  created_at date,
  updated_at datetime
);

CREATE TABLE comments (
  id integer PRIMARY KEY NOT NULL AUTO_INCREMENT,
  content text,
  user_id integer,
  post_id integer,
  created_at datetime,
  updated_at datetime
);

CREATE TABLE likes (
  id integer PRIMARY KEY NOT NULL AUTO_INCREMENT,
  user_id integer,
  post_id integer,
  comment_id integer
);

ALTER TABLE posts ADD CONSTRAINT fk_posts_users FOREIGN KEY (user_id) REFERENCES users(id)
ALTER TABLE comments ADD CONSTRAINT fk_comments_user FOREIGN KEY(user_id) REFERENCES users(id)
ALTER TABLE comments ADD CONSTRAINT fk_comments_posts FOREIGN KEY(post_id) REFERENCES posts(id)
ALTER TABLE likes ADD CONSTRAINT fk_likes_user FOREIGN KEY(user_id) REFERENCES users(id)
ALTER TABLE likes ADD CONSTRAINT fk_likes_posts FOREIGN KEY(post_id) REFERENCES posts(id)