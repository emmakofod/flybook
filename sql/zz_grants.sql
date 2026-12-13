REVOKE ALL PRIVILEGES ON `flybook`.* FROM 'flybook_app'@'%';
GRANT SELECT ON `flybook`.`airports` TO 'flybook_app'@'%';
GRANT SELECT ON `flybook`.`flights` TO 'flybook_app'@'%';
GRANT SELECT, UPDATE (`token`) ON `flybook`.`passengers` TO 'flybook_app'@'%';
GRANT INSERT ON `flybook`.`bookings` TO 'flybook_app'@'%';