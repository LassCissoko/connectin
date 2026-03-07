-- CREATE DATABASE connectin;
USE connectin;
 
CREATE TABLE users (
  id integer PRIMARY KEY NOT NULL AUTO_INCREMENT,
  firstname varchar(255) NOT NULL,
  lastname varchar(255) NOT NULL,
  email varchar(255) UNIQUE NOT NULL,
  password varchar(255) NOT NULL,
  created_at datetime,
  updated_at datetime
);
 
CREATE TABLE posts (
  id integer PRIMARY KEY NOT NULL AUTO_INCREMENT,
  user_id integer NOT NULL,
  content text,
  post_likes,
  created_at datetime,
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
 
CREATE TABLE post_likes (
  id integer PRIMARY KEY NOT NULL AUTO_INCREMENT,
  user_id integer NOT NULL,
  post_id integer NOT NULL,
  created_at datetime,
  updated_at datetime

);
 
CREATE TABLE comment_likes (
  id INTEGER PRIMARY KEY NOT NULL AUTO_INCREMENT,
  user_id integer NOT NULL,
  comment_id integer NOT NULL,
  created_at datetime,
  updated_at datetime
);
 
/* Contraintes des relations*/
ALTER TABLE posts ADD CONSTRAINT fk_posts_users FOREIGN KEY (user_id) REFERENCES users(id);
ALTER TABLE comments ADD CONSTRAINT fk_comments_user FOREIGN KEY(user_id) REFERENCES users(id);
ALTER TABLE comments ADD CONSTRAINT fk_comments_posts FOREIGN KEY(post_id) REFERENCES posts(id);
 
/* Contraintes des likes*/
ALTER TABLE post_likes ADD CONSTRAINT fk_post_likes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;
ALTER TABLE post_likes ADD CONSTRAINT fk_post_likes_post FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE;
ALTER TABLE post_likes ADD CONSTRAINT unique_user_post_like UNIQUE (user_id, post_id); /* UNIQUE permet de liké que 1 seul post*/
ALTER TABLE comment_likes ADD CONSTRAINT fk_comment_like_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;
ALTER TABLE comment_likes ADD CONSTRAINT fk_comment_likes_comment FOREIGN KEY (comment_id) REFERENCES comments(id) ON DELETE CASCADE;
ALTER TABLE comment_likes ADD CONSTRAINT unique_user_comment_like UNIQUE (user_id, comment_id); /*UNIQUE permet de liké 1x un commentaire spécifié*/