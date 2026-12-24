-- =====================================================================
-- ToDoTaskManager — database schema (MySQL / MariaDB)
-- Based on the UFAZ-DB-004 model (task + priority/status/type/category,
-- tags via a junction table). Lookup values come from the front-end form.
-- Single-user app (no authentication) -> no users table.
--
--   mysql -u farhad -p < sql/schema.sql
-- =====================================================================

DROP DATABASE IF EXISTS taskmanager;
CREATE DATABASE taskmanager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taskmanager;

-- ---------- lookup tables ----------

-- Eisenhower-style priority: urgent (yes/no) x importance (0 = not, 1 = somewhat, 2 = important)
CREATE TABLE priority (
  idPriority  INT          NOT NULL AUTO_INCREMENT,
  label       VARCHAR(40)  NOT NULL,
  isUrgent    TINYINT(1)   NOT NULL,
  importance  TINYINT      NOT NULL,
  PRIMARY KEY (idPriority),
  UNIQUE (isUrgent, importance)
) ENGINE=InnoDB;

CREATE TABLE status (
  idStatus  INT          NOT NULL AUTO_INCREMENT,
  status    VARCHAR(30)  NOT NULL,
  PRIMARY KEY (idStatus),
  UNIQUE (status)
) ENGINE=InnoDB;

CREATE TABLE type (
  idType  INT          NOT NULL AUTO_INCREMENT,
  type    VARCHAR(30)  NOT NULL,
  PRIMARY KEY (idType),
  UNIQUE (type)
) ENGINE=InnoDB;

CREATE TABLE category (
  idCategory  INT          NOT NULL AUTO_INCREMENT,
  category    VARCHAR(30)  NOT NULL,
  PRIMARY KEY (idCategory),
  UNIQUE (category)
) ENGINE=InnoDB;

CREATE TABLE tag (
  idTag  INT          NOT NULL AUTO_INCREMENT,
  tag    VARCHAR(30)  NOT NULL,
  PRIMARY KEY (idTag),
  UNIQUE (tag)
) ENGINE=InnoDB;

-- ---------- main entity ----------

CREATE TABLE task (
  idTask           INT           NOT NULL AUTO_INCREMENT,
  task_name        VARCHAR(150)  NOT NULL,
  description      TEXT          NULL,
  place_of_action  VARCHAR(50)   NULL,
  deadline         DATE          NULL,
  created_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  completed_at     DATETIME      NULL,          -- set when the status becomes 'completed'
  archived         TINYINT(1)    NOT NULL DEFAULT 0,
  idPriority       INT           NOT NULL,
  idStatus         INT           NOT NULL,
  idType           INT           NOT NULL,
  idCategory       INT           NULL,          -- optional in the form
  PRIMARY KEY (idTask),
  FOREIGN KEY (idPriority) REFERENCES priority(idPriority),
  FOREIGN KEY (idStatus)   REFERENCES status(idStatus),
  FOREIGN KEY (idType)     REFERENCES type(idType),
  FOREIGN KEY (idCategory) REFERENCES category(idCategory) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- many-to-many: task <-> tag ----------

CREATE TABLE task_tag (
  idTask  INT NOT NULL,
  idTag   INT NOT NULL,
  PRIMARY KEY (idTask, idTag),
  FOREIGN KEY (idTask) REFERENCES task(idTask) ON DELETE CASCADE,
  FOREIGN KEY (idTag)  REFERENCES tag(idTag)   ON DELETE CASCADE
) ENGINE=InnoDB;
