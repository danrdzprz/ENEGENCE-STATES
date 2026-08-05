-- create databases
CREATE DATABASE IF NOT EXISTS `enegence_states`;
CREATE DATABASE IF NOT EXISTS `enegence_states_test`;

-- CREATE USER 'enegence_states_user'@'localhost' IDENTIFIED BY 'secret';
GRANT ALL PRIVILEGES ON enegence_states.* TO 'enegence_states_user'@'%';
GRANT ALL PRIVILEGES ON enegence_states_test.* TO 'enegence_states_user'@'%';