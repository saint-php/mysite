CREATE TABLE info_user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fname VARCHAR(100),
    last_name VARCHAR(100),
    other_names VARCHAR(150),
    username VARCHAR(150),
    email VARCHAR(200),
    pass VARCHAR(255),
    country VARCHAR(100),
    datetime DATETIME,
    phone VARCHAR(20),
    gender VARCHAR(10),
    class_level VARCHAR(20),
    school_doc VARCHAR(255),
    photo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
