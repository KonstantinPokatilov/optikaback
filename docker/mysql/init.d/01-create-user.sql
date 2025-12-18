CREATE USER IF NOT EXISTS 'optikaback'@'%' IDENTIFIED BY 'optika123';

GRANT ALL PRIVILEGES ON app.* TO 'optikaback'@'%';

GRANT ALL PRIVILEGES ON optikaback.* TO 'optikaback'@'%';

FLUSH PRIVILEGES;