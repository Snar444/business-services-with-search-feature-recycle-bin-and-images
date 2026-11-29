USE business_service;

CREATE TABLE users (
    user_id          INT AUTO_INCREMENT PRIMARY KEY,
    first_name       VARCHAR(50)  NOT NULL,
    last_name        VARCHAR(50)  NOT NULL,
    address          VARCHAR(255) NOT NULL,
    age              INT          NOT NULL,
    email            VARCHAR(100) NOT NULL UNIQUE,
    username         VARCHAR(50)  NOT NULL UNIQUE,
    password_hash    VARCHAR(255) NOT NULL,
    date_registered  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE chefs
    ADD COLUMN added_by        INT       NULL,
    ADD COLUMN last_updated_by INT       NULL,
    ADD COLUMN last_updated    TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    ADD CONSTRAINT fk_chefs_added_by   FOREIGN KEY (added_by)        REFERENCES users(user_id),
    ADD CONSTRAINT fk_chefs_updated_by FOREIGN KEY (last_updated_by) REFERENCES users(user_id);

ALTER TABLE clients
    ADD COLUMN added_by        INT       NULL,
    ADD COLUMN last_updated_by INT       NULL,
    ADD COLUMN last_updated    TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    ADD CONSTRAINT fk_clients_added_by   FOREIGN KEY (added_by)        REFERENCES users(user_id),
    ADD CONSTRAINT fk_clients_updated_by FOREIGN KEY (last_updated_by) REFERENCES users(user_id);

UPDATE chefs   SET last_updated = date_added;
UPDATE clients SET last_updated = date_added;

CREATE TABLE activity_logs (
    log_id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id          INT          NOT NULL,
    action           VARCHAR(20)  NOT NULL,
    table_name       VARCHAR(50)  NOT NULL,
    record_id        INT          NULL,
    details          VARCHAR(255) NULL,
    log_time         TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_logs_user
        FOREIGN KEY (user_id) REFERENCES users(user_id)
);

USE business_service;

ALTER TABLE clients
    ADD COLUMN is_deleted  TINYINT(1)   NOT NULL DEFAULT 0,
    ADD COLUMN deleted_by  INT          NULL,
    ADD COLUMN deleted_at  DATETIME     NULL,
    ADD COLUMN image_path  VARCHAR(255) NULL,
    ADD CONSTRAINT fk_clients_deleted_by
        FOREIGN KEY (deleted_by) REFERENCES users(user_id);