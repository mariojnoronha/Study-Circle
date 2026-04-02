<?php

$ALL_SUBJECTS = [

    "Core Subjects" => [
        "Basic Electrical and Electronics",
        "Digital Electronics and Logic Circuits",
        "Programming in C",
        "Object Oriented Programming with Java",
        "Engineering Graphics and Design",
        "Data Structures and Algorithms",
        "Engineering Mathematics I",
        "Engineering Mathematics II",
        "Engineering Mathematics III",
        "Engineering Physics",
        "Engineering Chemistry / Modern Biology",
        "English Communication",
        "Environmental Studies",
        "Problem Solving Using Python",
        "Database Management Systems",
        "Computer Organization and Architecture",
        "Operating Systems",
        "Formal Language and Automata Theory",
        "Computer Networks",
        "Web Technology",
        "Discrete Mathematics",
        "Technical Writing / Business Communication",
        "Organizational Behavior",
        "Constitution of India / Essence of Indian Knowledge Tradition",
        "Artificial Intelligence and Applications",
        "Machine Learning",
        "Algorithm Design and Analysis",
        "Mathematics IV",
        "Management Information Systems",
        "Capstone Design I",
        "Capstone Design II",
        "Software Engineering",
    ],

    "Professional Electives" => [
        "Data Warehousing and Data Mining",
        "Parallel and Distributed Computing",
        "Android Programming",
        "Computer Graphics",
        "Cloud / Edge / Fog Computing",
        "Natural Language Processing",
        "ERP and IT Service Management",
        "Compiler Design",
        "Cryptography and Network Security",
        "Computer Vision and Image Processing",
        "Blockchain Technology",
        "Information Retrieval (Text Analytics)",
        "Deep Learning",
        "IoT",
        "Soft Computing",
        "Cyber Physical Systems",
    ],

    "Open Electives" => [
        "Microprocessor and Microcontroller",
        "Bioinformatics",
        "VLSI and Embedded Systems",
        "Wireless / Mobile Communication",
        "Big-Data Analytics",
        "Social Network Analysis",
        "Information Theory and Coding",
        "Robotic Process Automation",
        "Decision Sciences",
        "Financial Management",
        "Marketing Management",
        "Technology and Operation Management",
        "Entrepreneurship and Start-up",
        "Cyber Laws and Ethics",
        "Business Strategies",
        "Public Administration and Governance",
    ],

];

$SUBJECTS_FLAT = [];
foreach ($ALL_SUBJECTS as $group => $list) {
    foreach ($list as $subj) {
        $SUBJECTS_FLAT[] = $subj;
    }
}
?>
