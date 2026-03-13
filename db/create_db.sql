-- 1. Nettoyage et création du schéma
DROP SCHEMA IF EXISTS prevention CASCADE;
-- Pas de message si le schéma n'existe pas
CREATE SCHEMA IF NOT EXISTS prevention AUTHORIZATION prevention_user;
SET search_path TO prevention;
-- Accorder les droits par défaut à prevention
ALTER DEFAULT PRIVILEGES IN SCHEMA prevention GRANT ALL PRIVILEGES ON TABLES TO prevention_user;
GRANT USAGE, SELECT ON ALL SEQUENCES IN SCHEMA prevention TO prevention_user;

-- Pour hacher un mot de passe avec Blowfish
CREATE EXTENSION IF NOT EXISTS pgcrypto;

----------------------------------------------------
-- USERS
----------------------------------------------------

CREATE TABLE users (
                       id              SERIAL PRIMARY KEY,
                       cas_uid         VARCHAR(120) UNIQUE,
                       username        VARCHAR(120) UNIQUE,
                       password_hash   VARCHAR(255),
                       prenom      VARCHAR(120),
                       nom       VARCHAR(120),
                       email           VARCHAR(190),
                       role            VARCHAR(30) DEFAULT 'user',
                       created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                       updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_users_cas_uid
    ON users(cas_uid);

CREATE INDEX idx_users_role
    ON users(role);

----------------------------------------------------
-- GLOBAL CONTENT (page formation)
----------------------------------------------------

CREATE TABLE global_content (
                                id              SERIAL PRIMARY KEY,
                                title           VARCHAR(255) NOT NULL,
                                body_html       TEXT,
                                pdf_path        TEXT,
                                portfolio_path  TEXT,
                                is_active       BOOLEAN DEFAULT TRUE,
                                created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                                updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

----------------------------------------------------
-- QCM QUESTIONS
----------------------------------------------------

CREATE TABLE qcm_questions (
                               id              SERIAL PRIMARY KEY,
                               question_text   TEXT NOT NULL,
                               is_active       BOOLEAN DEFAULT TRUE,
                               created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                               updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_questions_active
    ON qcm_questions(is_active);

----------------------------------------------------
-- QCM CHOICES
----------------------------------------------------

CREATE TABLE qcm_choices (
                             id              SERIAL PRIMARY KEY,
                             question_id     BIGINT NOT NULL,
                             choice_text     TEXT NOT NULL,
                             is_correct      BOOLEAN DEFAULT FALSE,
                             created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

                             CONSTRAINT fk_choice_question
                                 FOREIGN KEY (question_id)
                                     REFERENCES qcm_questions(id)
                                     ON DELETE CASCADE
);

CREATE INDEX idx_choices_question
    ON qcm_choices(question_id);

----------------------------------------------------
-- QCM SUBMISSIONS
----------------------------------------------------

CREATE TABLE qcm_submissions (
                                 id              SERIAL PRIMARY KEY,
                                 user_id         BIGINT NOT NULL,
                                 signature_text  VARCHAR(255),
                                 submitted_at    TIMESTAMP,
                                 mail_status     VARCHAR(30) DEFAULT 'pending',
                                 mail_sent_at    TIMESTAMP,
                                 mail_error      TEXT,
                                 created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                                 updated_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

                                 CONSTRAINT fk_submission_user
                                     FOREIGN KEY (user_id)
                                         REFERENCES users(id)
                                         ON DELETE CASCADE
);

CREATE INDEX idx_submissions_user
    ON qcm_submissions(user_id);

CREATE INDEX idx_submissions_status
    ON qcm_submissions(mail_status);

----------------------------------------------------
-- QCM ANSWERS
----------------------------------------------------

CREATE TABLE qcm_answers (
                             id              SERIAL PRIMARY KEY,
                             submission_id   BIGINT NOT NULL,
                             question_id     BIGINT NOT NULL,
                             choice_id       BIGINT NOT NULL,
                             created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

                             CONSTRAINT fk_answer_submission
                                 FOREIGN KEY (submission_id)
                                     REFERENCES qcm_submissions(id)
                                     ON DELETE CASCADE,

                             CONSTRAINT fk_answer_question
                                 FOREIGN KEY (question_id)
                                     REFERENCES qcm_questions(id)
                                     ON DELETE CASCADE,

                             CONSTRAINT fk_answer_choice
                                 FOREIGN KEY (choice_id)
                                     REFERENCES qcm_choices(id)
                                     ON DELETE CASCADE
);

CREATE INDEX idx_answers_submission
    ON qcm_answers(submission_id);

CREATE INDEX idx_answers_question
    ON qcm_answers(question_id);

----------------------------------------------------
-- DONNÉES INITIALES
----------------------------------------------------

INSERT INTO users (
    username,
    password_hash,
    role,
    prenom,
    nom,
    email
)
VALUES (
           'admin',
           crypt('admin123', gen_salt('bf', 8)),
           'admin',
           'Admin',
           'Local',
           'admin@local'
       );

INSERT INTO global_content (
    title,
    body_html
)
VALUES (
           'Formation prévention',
           '<p>Bienvenue sur la plateforme de formation prévention du laboratoire.</p>'
       );

----------------------------------------------------

COMMIT;