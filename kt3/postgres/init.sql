CREATE TABLE IF NOT EXISTS results (
    id SERIAL PRIMARY KEY,
    question1_answer TEXT NOT NULL,
    question2_answer TEXT NOT NULL,
    question3_answer TEXT NOT NULL,
    submitted_at TIMESTAMP WITH TIME ZONE DEFAULT CURRENT_TIMESTAMP
);

GRANT ALL PRIVILEGES ON TABLE results TO survey_user;
GRANT USAGE, SELECT ON SEQUENCE results_id_seq TO survey_user;