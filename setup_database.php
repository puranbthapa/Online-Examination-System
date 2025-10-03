<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "online_exam_system";

try {
    // Create connection
    $conn = new mysqli($servername, $username, $password);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Create database
    $sql = "CREATE DATABASE IF NOT EXISTS $dbname";
    if ($conn->query($sql) === TRUE) {
        echo "Database created successfully or already exists<br>";
    } else {
        echo "Error creating database: " . $conn->error . "<br>";
    }
    
    // Select database
    $conn->select_db($dbname);
    
    // Create students table
    $sql = "CREATE TABLE IF NOT EXISTS students (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        roll_number VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(255),
        class VARCHAR(10) DEFAULT '8',
        section VARCHAR(10),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Students table created successfully<br>";
    } else {
        echo "Error creating students table: " . $conn->error . "<br>";
    }
    
    // Create exam_sessions table
    $sql = "CREATE TABLE IF NOT EXISTS exam_sessions (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        student_name VARCHAR(255) NOT NULL,
        roll_number VARCHAR(50) NOT NULL,
        exam_subject VARCHAR(100) DEFAULT 'Computer Science',
        start_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        end_time TIMESTAMP NULL,
        duration INT(11) DEFAULT 1200,
        total_questions INT(11) DEFAULT 10,
        answered_questions INT(11) DEFAULT 0,
        correct_answers INT(11) DEFAULT 0,
        total_marks INT(11) DEFAULT 0,
        percentage DECIMAL(5,2) DEFAULT 0.00,
        status ENUM('in_progress', 'completed', 'expired') DEFAULT 'in_progress',
        answers JSON,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Exam sessions table created successfully<br>";
    } else {
        echo "Error creating exam_sessions table: " . $conn->error . "<br>";
    }
    
    // Create questions table
    $sql = "CREATE TABLE IF NOT EXISTS questions (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        subject VARCHAR(100) DEFAULT 'Computer Science',
        class VARCHAR(10) DEFAULT '8',
        question_text TEXT NOT NULL,
        option_a VARCHAR(500) NOT NULL,
        option_b VARCHAR(500) NOT NULL,
        option_c VARCHAR(500) NOT NULL,
        option_d VARCHAR(500) NOT NULL,
        correct_answer ENUM('A', 'B', 'C', 'D') NOT NULL,
        marks INT(11) DEFAULT 1,
        difficulty ENUM('easy', 'medium', 'hard') DEFAULT 'medium',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Questions table created successfully<br>";
    } else {
        echo "Error creating questions table: " . $conn->error . "<br>";
    }
    
    // Insert subject-wise question bank
    $questions_by_subject = [
        // Computer Science Questions
        'Computer Science' => [
            // Class 6
            '6' => [
                [
                    'question' => 'What does CPU stand for?',
                    'a' => 'Central Processing Unit',
                    'b' => 'Computer Personal Unit',
                    'c' => 'Central Personal Unit',
                    'd' => 'Computer Processing Unit',
                    'correct' => 'A',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'Which is an input device?',
                    'a' => 'Monitor',
                    'b' => 'Printer',
                    'c' => 'Keyboard',
                    'd' => 'Speaker',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What is the full form of RAM?',
                    'a' => 'Random Access Memory',
                    'b' => 'Read Access Memory',
                    'c' => 'Rapid Access Memory',
                    'd' => 'Real Access Memory',
                    'correct' => 'A',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which software is used for typing documents?',
                    'a' => 'Paint',
                    'b' => 'Calculator',
                    'c' => 'Notepad',
                    'd' => 'Media Player',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What does WWW stand for?',
                    'a' => 'World Wide Web',
                    'b' => 'World Wide Network',
                    'c' => 'World Web Width',
                    'd' => 'Wide World Web',
                    'correct' => 'A',
                    'difficulty' => 'medium'
                ]
            ],
            // Class 7
            '7' => [
                [
                    'question' => 'Which programming language is easiest for beginners?',
                    'a' => 'C++',
                    'b' => 'Java',
                    'c' => 'Python',
                    'd' => 'Assembly',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is the extension of a Python file?',
                    'a' => '.txt',
                    'b' => '.py',
                    'c' => '.java',
                    'd' => '.cpp',
                    'correct' => 'B',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'Which of these is a web browser?',
                    'a' => 'MS Word',
                    'b' => 'Google Chrome',
                    'c' => 'Excel',
                    'd' => 'PowerPoint',
                    'correct' => 'B',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What does HTML stand for?',
                    'a' => 'High Tech Modern Language',
                    'b' => 'HyperText Markup Language',
                    'c' => 'Home Tool Markup Language',
                    'd' => 'Hyperlink and Text Markup Language',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which device stores data permanently?',
                    'a' => 'RAM',
                    'b' => 'Cache',
                    'c' => 'Hard Disk',
                    'd' => 'Register',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ]
            ],
            // Class 8
            '8' => [
                [
                    'question' => 'What does CPU stand for in computer terminology?',
                    'a' => 'Central Processing Unit',
                    'b' => 'Computer Personal Unit',
                    'c' => 'Central Personal Unit',
                    'd' => 'Computer Processing Unit',
                    'correct' => 'A',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'Which software is used to create presentations?',
                    'a' => 'MS Word',
                    'b' => 'MS Excel',
                    'c' => 'MS PowerPoint',
                    'd' => 'MS Paint',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What is the extension of a Microsoft Word document?',
                    'a' => '.txt',
                    'b' => '.doc or .docx',
                    'c' => '.pdf',
                    'd' => '.xls',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which key is used to delete characters to the left of the cursor?',
                    'a' => 'Delete',
                    'b' => 'Backspace',
                    'c' => 'Space',
                    'd' => 'Enter',
                    'correct' => 'B',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'Which of the following is an example of system software?',
                    'a' => 'MS Word',
                    'b' => 'Operating System',
                    'c' => 'Calculator',
                    'd' => 'Games',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ]
            ],
            // Class 9
            '9' => [
                [
                    'question' => 'Which data structure follows LIFO principle?',
                    'a' => 'Queue',
                    'b' => 'Stack',
                    'c' => 'Array',
                    'd' => 'Tree',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is the time complexity of binary search?',
                    'a' => 'O(n)',
                    'b' => 'O(n²)',
                    'c' => 'O(log n)',
                    'd' => 'O(1)',
                    'correct' => 'C',
                    'difficulty' => 'hard'
                ],
                [
                    'question' => 'Which programming paradigm does Java follow?',
                    'a' => 'Procedural',
                    'b' => 'Functional',
                    'c' => 'Object-Oriented',
                    'd' => 'Logic',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What does SQL stand for?',
                    'a' => 'Structured Query Language',
                    'b' => 'Simple Query Language',
                    'c' => 'System Query Language',
                    'd' => 'Standard Query Language',
                    'correct' => 'A',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'Which protocol is used for web browsing?',
                    'a' => 'FTP',
                    'b' => 'HTTP',
                    'c' => 'SMTP',
                    'd' => 'TCP',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ]
            ],
            // Class 10
            '10' => [
                [
                    'question' => 'Which of the following is NOT a programming language?',
                    'a' => 'Python',
                    'b' => 'JavaScript',
                    'c' => 'HTML',
                    'd' => 'C++',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is the output of 2^3 in most programming languages?',
                    'a' => '6',
                    'b' => '8',
                    'c' => '1',
                    'd' => '9',
                    'correct' => 'C',
                    'difficulty' => 'hard'
                ],
                [
                    'question' => 'In which year was the Internet invented?',
                    'a' => '1969',
                    'b' => '1979',
                    'c' => '1989',
                    'd' => '1999',
                    'correct' => 'A',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What does API stand for?',
                    'a' => 'Application Programming Interface',
                    'b' => 'Advanced Programming Interface',
                    'c' => 'Application Program Integration',
                    'd' => 'Advanced Program Integration',
                    'correct' => 'A',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which company developed the Java programming language?',
                    'a' => 'Microsoft',
                    'b' => 'Google',
                    'c' => 'Sun Microsystems',
                    'd' => 'Apple',
                    'correct' => 'C',
                    'difficulty' => 'hard'
                ]
            ]
        ],
        
        // Mathematics Questions
        'Mathematics' => [
            // Class 6
            '6' => [
                [
                    'question' => 'What is 15 + 27?',
                    'a' => '42',
                    'b' => '32',
                    'c' => '52',
                    'd' => '41',
                    'correct' => 'A',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What is the area of a rectangle with length 8 and width 5?',
                    'a' => '13',
                    'b' => '40',
                    'c' => '26',
                    'd' => '30',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is 144 ÷ 12?',
                    'a' => '10',
                    'b' => '11',
                    'c' => '12',
                    'd' => '13',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'Which number is prime?',
                    'a' => '4',
                    'b' => '6',
                    'c' => '7',
                    'd' => '9',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is 3/4 as a decimal?',
                    'a' => '0.25',
                    'b' => '0.5',
                    'c' => '0.75',
                    'd' => '0.34',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ]
            ],
            // Class 7
            '7' => [
                [
                    'question' => 'What is the value of x in: 2x + 5 = 15?',
                    'a' => '5',
                    'b' => '10',
                    'c' => '7',
                    'd' => '8',
                    'correct' => 'A',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is the perimeter of a square with side 6 cm?',
                    'a' => '12 cm',
                    'b' => '18 cm',
                    'c' => '24 cm',
                    'd' => '36 cm',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What is 25% of 80?',
                    'a' => '15',
                    'b' => '20',
                    'c' => '25',
                    'd' => '30',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which is the largest: 0.7, 3/4, or 0.8?',
                    'a' => '0.7',
                    'b' => '3/4',
                    'c' => '0.8',
                    'd' => 'All are equal',
                    'correct' => 'C',
                    'difficulty' => 'hard'
                ],
                [
                    'question' => 'What is the sum of angles in a triangle?',
                    'a' => '90°',
                    'b' => '180°',
                    'c' => '270°',
                    'd' => '360°',
                    'correct' => 'B',
                    'difficulty' => 'easy'
                ]
            ],
            // Class 8
            '8' => [
                [
                    'question' => 'What is the square root of 64?',
                    'a' => '6',
                    'b' => '7',
                    'c' => '8',
                    'd' => '9',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What is 2³?',
                    'a' => '6',
                    'b' => '8',
                    'c' => '9',
                    'd' => '12',
                    'correct' => 'B',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'In the equation y = 2x + 3, what is y when x = 4?',
                    'a' => '10',
                    'b' => '11',
                    'c' => '12',
                    'd' => '13',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is the area of a circle with radius 3? (Use π = 3.14)',
                    'a' => '18.84',
                    'b' => '28.26',
                    'c' => '38.14',
                    'd' => '48.26',
                    'correct' => 'B',
                    'difficulty' => 'hard'
                ],
                [
                    'question' => 'What type of triangle has all sides equal?',
                    'a' => 'Scalene',
                    'b' => 'Isosceles',
                    'c' => 'Equilateral',
                    'd' => 'Right-angled',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ]
            ]
        ],
        
        // Science Questions
        'Science' => [
            // Class 6
            '6' => [
                [
                    'question' => 'Which planet is closest to the Sun?',
                    'a' => 'Venus',
                    'b' => 'Mercury',
                    'c' => 'Earth',
                    'd' => 'Mars',
                    'correct' => 'B',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What do plants need to make food?',
                    'a' => 'Sunlight and water only',
                    'b' => 'Sunlight, water, and carbon dioxide',
                    'c' => 'Water and carbon dioxide only',
                    'd' => 'Sunlight only',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'How many bones are there in an adult human body?',
                    'a' => '106',
                    'b' => '206',
                    'c' => '306',
                    'd' => '406',
                    'correct' => 'B',
                    'difficulty' => 'hard'
                ],
                [
                    'question' => 'What is the hardest natural substance?',
                    'a' => 'Gold',
                    'b' => 'Iron',
                    'c' => 'Diamond',
                    'd' => 'Silver',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which gas do plants absorb from the air?',
                    'a' => 'Oxygen',
                    'b' => 'Nitrogen',
                    'c' => 'Carbon dioxide',
                    'd' => 'Hydrogen',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ]
            ],
            // Class 7
            '7' => [
                [
                    'question' => 'What is the chemical symbol for water?',
                    'a' => 'H2O',
                    'b' => 'CO2',
                    'c' => 'O2',
                    'd' => 'H2SO4',
                    'correct' => 'A',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'Which organ in the human body produces insulin?',
                    'a' => 'Liver',
                    'b' => 'Kidney',
                    'c' => 'Pancreas',
                    'd' => 'Heart',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is the speed of light?',
                    'a' => '3 × 10⁶ m/s',
                    'b' => '3 × 10⁷ m/s',
                    'c' => '3 × 10⁸ m/s',
                    'd' => '3 × 10⁹ m/s',
                    'correct' => 'C',
                    'difficulty' => 'hard'
                ],
                [
                    'question' => 'Which element has the chemical symbol Fe?',
                    'a' => 'Fluorine',
                    'b' => 'Iron',
                    'c' => 'Francium',
                    'd' => 'Fermium',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What type of animal is a dolphin?',
                    'a' => 'Fish',
                    'b' => 'Reptile',
                    'c' => 'Mammal',
                    'd' => 'Amphibian',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ]
            ],
            // Class 8
            '8' => [
                [
                    'question' => 'What is the smallest unit of matter?',
                    'a' => 'Molecule',
                    'b' => 'Atom',
                    'c' => 'Cell',
                    'd' => 'Electron',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which force keeps planets in orbit around the Sun?',
                    'a' => 'Magnetic force',
                    'b' => 'Electric force',
                    'c' => 'Gravitational force',
                    'd' => 'Nuclear force',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What is the pH of pure water?',
                    'a' => '6',
                    'b' => '7',
                    'c' => '8',
                    'd' => '9',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which scientist proposed the theory of evolution?',
                    'a' => 'Newton',
                    'b' => 'Einstein',
                    'c' => 'Darwin',
                    'd' => 'Galileo',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is the main component of the Sun?',
                    'a' => 'Oxygen',
                    'b' => 'Carbon',
                    'c' => 'Hydrogen',
                    'd' => 'Helium',
                    'correct' => 'C',
                    'difficulty' => 'hard'
                ]
            ]
        ],
        
        // English Questions
        'English' => [
            // Class 6
            '6' => [
                [
                    'question' => 'What is the plural of "child"?',
                    'a' => 'Childs',
                    'b' => 'Children',
                    'c' => 'Childes',
                    'd' => 'Childrens',
                    'correct' => 'B',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'Which is a synonym for "happy"?',
                    'a' => 'Sad',
                    'b' => 'Angry',
                    'c' => 'Joyful',
                    'd' => 'Tired',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What type of word is "quickly"?',
                    'a' => 'Noun',
                    'b' => 'Verb',
                    'c' => 'Adjective',
                    'd' => 'Adverb',
                    'correct' => 'D',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which sentence is correct?',
                    'a' => 'She don\'t like apples',
                    'b' => 'She doesn\'t like apples',
                    'c' => 'She doesn\'t likes apples',
                    'd' => 'She don\'t likes apples',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is the opposite of "hot"?',
                    'a' => 'Warm',
                    'b' => 'Cool',
                    'c' => 'Cold',
                    'd' => 'Mild',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ]
            ],
            // Class 7
            '7' => [
                [
                    'question' => 'Which is the correct past tense of "run"?',
                    'a' => 'Runned',
                    'b' => 'Run',
                    'c' => 'Ran',
                    'd' => 'Running',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What is a metaphor?',
                    'a' => 'A direct comparison using like or as',
                    'b' => 'A direct comparison without using like or as',
                    'c' => 'A question asked for effect',
                    'd' => 'An exaggeration',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which punctuation mark shows possession?',
                    'a' => 'Comma',
                    'b' => 'Period',
                    'c' => 'Apostrophe',
                    'd' => 'Semicolon',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'What is the superlative form of "good"?',
                    'a' => 'Gooder',
                    'b' => 'Better',
                    'c' => 'Best',
                    'd' => 'Most good',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which word is a preposition?',
                    'a' => 'Run',
                    'b' => 'Blue',
                    'c' => 'Under',
                    'd' => 'Quickly',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ]
            ]
        ],
        
        // Social Studies Questions
        'Social Studies' => [
            // Class 6
            '6' => [
                [
                    'question' => 'Which continent is known as the "Dark Continent"?',
                    'a' => 'Asia',
                    'b' => 'Africa',
                    'c' => 'Europe',
                    'd' => 'Australia',
                    'correct' => 'B',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'What is the capital of India?',
                    'a' => 'Mumbai',
                    'b' => 'Kolkata',
                    'c' => 'New Delhi',
                    'd' => 'Chennai',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'Which river is called the "Ganga" in India?',
                    'a' => 'Nile',
                    'b' => 'Amazon',
                    'c' => 'Ganges',
                    'd' => 'Mississippi',
                    'correct' => 'C',
                    'difficulty' => 'easy'
                ],
                [
                    'question' => 'How many states are there in India?',
                    'a' => '26',
                    'b' => '27',
                    'c' => '28',
                    'd' => '29',
                    'correct' => 'C',
                    'difficulty' => 'medium'
                ],
                [
                    'question' => 'Which is the largest ocean?',
                    'a' => 'Atlantic',
                    'b' => 'Indian',
                    'c' => 'Arctic',
                    'd' => 'Pacific',
                    'correct' => 'D',
                    'difficulty' => 'easy'
                ]
            ]
        ]
    ];
    
    // Check if questions already exist
    $result = $conn->query("SELECT COUNT(*) as count FROM questions");
    $row = $result->fetch_assoc();
    
    if ($row['count'] == 0) {
        // Insert all questions for each subject and class
        foreach ($questions_by_subject as $subject => $classes) {
            foreach ($classes as $class => $questions) {
                foreach ($questions as $q) {
                    $stmt = $conn->prepare(
                        "INSERT INTO questions (question_text, option_a, option_b, option_c, option_d, correct_answer, subject, class, difficulty) 
                         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                    );
                    $stmt->bind_param(
                        "sssssssss",
                        $q['question'],
                        $q['a'],
                        $q['b'],
                        $q['c'],
                        $q['d'],
                        $q['correct'],
                        $subject,
                        $class,
                        $q['difficulty']
                    );
                    $stmt->execute();
                }
            }
        }
        echo "Multi-subject question bank inserted successfully<br>";
    } else {
        echo "Questions already exist in database<br>";
    }
    
    // Create admin table
    $sql = "CREATE TABLE IF NOT EXISTS admin (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        email VARCHAR(255),
        full_name VARCHAR(255),
        role ENUM('admin', 'teacher') DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Admin table created successfully<br>";
    } else {
        echo "Error creating admin table: " . $conn->error . "<br>";
    }

    // Create exams table
    $sql = "CREATE TABLE IF NOT EXISTS exams (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        subject VARCHAR(100) NOT NULL,
        class VARCHAR(10) NOT NULL,
        duration_minutes INT(11) NOT NULL DEFAULT 20,
        total_questions INT(11) NOT NULL DEFAULT 10,
        start_date DATETIME NOT NULL,
        end_date DATETIME NOT NULL,
        instructions TEXT,
        status ENUM('active', 'inactive', 'scheduled') DEFAULT 'inactive',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Exams table created successfully<br>";
    } else {
        echo "Error creating exams table: " . $conn->error . "<br>";
    }

    // Create exam_questions linking table
    $sql = "CREATE TABLE IF NOT EXISTS exam_questions (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        exam_id INT(11) NOT NULL,
        question_id INT(11) NOT NULL,
        question_order INT(11) DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
        FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
        UNIQUE KEY unique_exam_question (exam_id, question_id)
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Exam-Questions linking table created successfully<br>";
    } else {
        echo "Error creating exam_questions table: " . $conn->error . "<br>";
    }

    // Create student_exams table for tracking exam assignments
    $sql = "CREATE TABLE IF NOT EXISTS student_exams (
        id INT(11) AUTO_INCREMENT PRIMARY KEY,
        student_id INT(11) NOT NULL,
        exam_id INT(11) NOT NULL,
        assigned_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        status ENUM('assigned', 'in_progress', 'completed', 'expired') DEFAULT 'assigned',
        start_time TIMESTAMP NULL,
        completed_date TIMESTAMP NULL,
        score INT(11) DEFAULT 0,
        percentage DECIMAL(5,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
        FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
        UNIQUE KEY unique_student_exam (student_id, exam_id)
    )";
    
    if ($conn->query($sql) === TRUE) {
        echo "Student-Exams assignment table created successfully<br>";
    } else {
        echo "Error creating student_exams table: " . $conn->error . "<br>";
    }
    
    // Insert default admin
    $admin_exists = $conn->query("SELECT COUNT(*) as count FROM admin")->fetch_assoc();
    if ($admin_exists['count'] == 0) {
        $default_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            "INSERT INTO admin (username, password, email, full_name) 
             VALUES ('admin', ?, 'admin@school.edu', 'System Administrator')"
        );
        $stmt->bind_param("s", $default_password);
        $stmt->execute();
        echo "Default admin user created (username: admin, password: admin123)<br>";
    }
    
    // Insert demo students organized by class
    $students_exists = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc();
    if ($students_exists['count'] == 0) {
        
        // Define students by class with different subjects and roll number patterns
        $students_by_class = [
            // Class 6 Students
            '6' => [
                ['Aadhya Singh', '6CS001', 'aadhya.singh@student.school.edu', '6', 'A'],
                ['Arjun Patel', '6CS002', 'arjun.patel@student.school.edu', '6', 'A'],
                ['Diya Sharma', '6CS003', 'diya.sharma@student.school.edu', '6', 'A'],
                ['Kabir Gupta', '6CS004', 'kabir.gupta@student.school.edu', '6', 'A'],
                ['Myra Agarwal', '6CS005', 'myra.agarwal@student.school.edu', '6', 'B'],
                ['Reyansh Kumar', '6CS006', 'reyansh.kumar@student.school.edu', '6', 'B'],
                ['Saanvi Jain', '6CS007', 'saanvi.jain@student.school.edu', '6', 'B'],
                ['Vihaan Verma', '6CS008', 'vihaan.verma@student.school.edu', '6', 'B'],
            ],
            
            // Class 7 Students  
            '7' => [
                ['Anaya Mehta', '7CS001', 'anaya.mehta@student.school.edu', '7', 'A'],
                ['Aryan Reddy', '7CS002', 'aryan.reddy@student.school.edu', '7', 'A'],
                ['Isha Mishra', '7CS003', 'isha.mishra@student.school.edu', '7', 'A'],
                ['Vivaan Nair', '7CS004', 'vivaan.nair@student.school.edu', '7', 'A'],
                ['Aadya Sood', '7CS005', 'aadya.sood@student.school.edu', '7', 'B'],
                ['Atharv Bansal', '7CS006', 'atharv.bansal@student.school.edu', '7', 'B'],
                ['Kiara Kapoor', '7CS007', 'kiara.kapoor@student.school.edu', '7', 'B'],
                ['Ishaan Choudhary', '7CS008', 'ishaan.choudhary@student.school.edu', '7', 'B'],
            ],
            
            // Class 8 Students (Current exam class)
            '8' => [
                ['Aarav Sharma', '8CS001', 'aarav.sharma@student.school.edu', '8', 'A'],
                ['Diya Patel', '8CS002', 'diya.patel@student.school.edu', '8', 'A'],
                ['Arjun Singh', '8CS003', 'arjun.singh@student.school.edu', '8', 'A'],
                ['Anaya Gupta', '8CS004', 'anaya.gupta@student.school.edu', '8', 'A'],
                ['Vivaan Kumar', '8CS005', 'vivaan.kumar@student.school.edu', '8', 'B'],
                ['Isha Agarwal', '8CS006', 'isha.agarwal@student.school.edu', '8', 'B'],
                ['Reyansh Jain', '8CS007', 'reyansh.jain@student.school.edu', '8', 'B'],
                ['Myra Verma', '8CS008', 'myra.verma@student.school.edu', '8', 'B'],
                ['Kabir Mehta', '8CS009', 'kabir.mehta@student.school.edu', '8', 'C'],
                ['Saanvi Reddy', '8CS010', 'saanvi.reddy@student.school.edu', '8', 'C'],
                ['Atharv Mishra', '8CS011', 'atharv.mishra@student.school.edu', '8', 'C'],
                ['Kiara Nair', '8CS012', 'kiara.nair@student.school.edu', '8', 'C'],
            ],
            
            // Class 9 Students
            '9' => [
                ['Vihaan Sood', '9CS001', 'vihaan.sood@student.school.edu', '9', 'A'],
                ['Aadya Bansal', '9CS002', 'aadya.bansal@student.school.edu', '9', 'A'],
                ['Aryan Kapoor', '9CS003', 'aryan.kapoor@student.school.edu', '9', 'A'],
                ['Navya Choudhary', '9CS004', 'navya.choudhary@student.school.edu', '9', 'A'],
                ['Ishaan Saxena', '9CS005', 'ishaan.saxena@student.school.edu', '9', 'B'],
                ['Riya Bhatt', '9CS006', 'riya.bhatt@student.school.edu', '9', 'B'],
                ['Ayaan Das', '9CS007', 'ayaan.das@student.school.edu', '9', 'B'],
                ['Avni Malhotra', '9CS008', 'avni.malhotra@student.school.edu', '9', 'B'],
            ],
            
            // Class 10 Students
            '10' => [
                ['Aadhav Iyer', '10CS001', 'aadhav.iyer@student.school.edu', '10', 'A'],
                ['Dhriti Tiwari', '10CS002', 'dhriti.tiwari@student.school.edu', '10', 'A'],
                ['Arnav Rao', '10CS003', 'arnav.rao@student.school.edu', '10', 'A'],
                ['Anvi Pandey', '10CS004', 'anvi.pandey@student.school.edu', '10', 'A'],
                ['Veer Chandra', '10CS005', 'veer.chandra@student.school.edu', '10', 'B'],
                ['Aarna Desai', '10CS006', 'aarna.desai@student.school.edu', '10', 'B'],
                ['Rudra Bhat', '10CS007', 'rudra.bhat@student.school.edu', '10', 'B'],
                ['Kavya Pillai', '10CS008', 'kavya.pillai@student.school.edu', '10', 'B'],
            ]
        ];
        
        // Flatten the array for insertion
        $demo_students = [];
        foreach ($students_by_class as $class => $students) {
            $demo_students = array_merge($demo_students, $students);
        }
        
        $stmt = $conn->prepare("INSERT INTO students (name, roll_number, email, class, section) VALUES (?, ?, ?, ?, ?)");
        $students_added = 0;
        
        foreach ($demo_students as $student) {
            $stmt->bind_param("sssss", $student[0], $student[1], $student[2], $student[3], $student[4]);
            if ($stmt->execute()) {
                $students_added++;
            }
        }
        
        $stmt->close();
        echo "Demo students added: {$students_added} students inserted successfully<br>";
    } else {
        echo "Students already exist in database<br>";
    }
    
    echo "<br><strong>Database setup completed successfully!</strong><br>";
    echo "<br><a href='index.php' class='btn btn-primary me-2'>Go to Exam Portal</a>";
    echo "<a href='demo_students.php' class='btn btn-success'>View Demo Students</a>";
    
} catch(Exception $e) {
    echo "Error: " . $e->getMessage();
}

// Close connection if it exists
if (isset($conn)) {
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Online Examination System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            font-family: 'Segoe UI', sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .setup-container {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            max-width: 800px;
            margin: 0 auto;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px 25px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <h2 class="text-center mb-4">
            <i class="fas fa-database me-2"></i>Database Setup Results
        </h2>
        <div class="setup-results">
            <!-- PHP output appears here -->
        </div>
    </div>
</body>
</html>