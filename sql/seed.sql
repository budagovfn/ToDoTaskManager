-- Lookup values (from the front-end form) + demo tasks (from mongoDBdatabase.js)
--   mysql -u farhad -p taskmanager < sql/seed.sql
SET NAMES utf8mb4;

INSERT INTO priority (idPriority, label, isUrgent, importance) VALUES
  (1, 'urgent, important',              1, 2),
  (2, 'not urgent, important',          0, 2),
  (3, 'urgent, somewhat important',     1, 1),
  (4, 'not urgent, somewhat important', 0, 1),
  (5, 'urgent, not important',          1, 0),
  (6, 'not urgent, not important',      0, 0);

INSERT INTO status (idStatus, status) VALUES
  (1, 'not completed'),
  (2, 'completed'),
  (3, 'freezed'),
  (4, 'in progress');

INSERT INTO type (idType, type) VALUES
  (1, 'fixed'),
  (2, 'floating'),
  (3, 'all-day-work');

INSERT INTO category (idCategory, category) VALUES
  (1, 'work'),
  (2, 'study'),
  (3, 'home'),
  (4, 'personal'),
  (5, 'miscellanea');

INSERT INTO tag (idTag, tag) VALUES
  (1, 'quick'), (2, 'online'), (3, 'team'), (4, 'weekend');

INSERT INTO task (idTask, task_name, description, place_of_action, deadline, idPriority, idStatus, idType, idCategory) VALUES
  (1,  'Clean the kitchen',               NULL,                         'Home',        '2024-02-01', 6, 2, 2, 3),
  (2,  'Prepare Q1 budget report',        'Collect expenses first',     'Office',      '2024-02-03', 1, 1, 1, 1),
  (3,  'Complete Python course module 4', NULL,                         'Online',      '2024-02-05', 2, 1, 2, 2),
  (4,  'Attend morning yoga class',       NULL,                         'Gym',         '2024-02-06', 4, 1, 1, 4),
  (5,  'Review and pay monthly bills',    'Electricity, internet',      'Bank',        '2024-02-07', 1, 1, 2, 5),
  (6,  'Lead weekly team standup',        NULL,                         'Office',      '2024-02-08', 5, 1, 1, 1),
  (7,  'Fix leaking bathroom faucet',     NULL,                         'Home',        '2024-02-09', 3, 3, 2, 3),
  (8,  'Brainstorm ideas for new app',    NULL,                         'Coffee shop', '2024-02-10', 2, 1, 3, 4),
  (9,  'Annual health checkup',           NULL,                         'Clinic',      '2024-02-11', 2, 1, 1, 4),
  (10, 'Submit tax return documents',     NULL,                         'Online',      '2024-02-12', 1, 2, 2, 5);

INSERT INTO task_tag (idTask, idTag) VALUES
  (2, 3), (3, 2), (5, 1), (6, 3), (7, 4), (8, 3), (10, 2);
