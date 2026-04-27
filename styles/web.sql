
CREATE TABLE user_data(
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(30),
    email VARCHAR(30),
    password VARCHAR(30) 
    );

CREATE TABLE noites(
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    Titile	varchar(50),
    des	varchar(300),
    image_name	varchar(70),
    video_name	varchar(70),
    FOREIGN KEY(user_id) REFERENCES user_data(user_id)
    );




--  AUTO_INCREMENT PRIMARY KEY