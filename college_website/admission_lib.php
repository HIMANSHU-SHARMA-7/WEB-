<?php
const COURSES = ['cse'=>'Computer Science Engineering','ece'=>'Electronics & Communication Engineering','me'=>'Mechanical Engineering','civil'=>'Civil Engineering','ee'=>'Electrical Engineering'];
const GENDERS = ['male'=>'Male','female'=>'Female','other'=>'Other'];

function read_admission() {
    $d = [];
    foreach (['student_name','roll_number','dob','email','mobile','course','address','gender'] as $k) {
        $v = $_POST[$k] ?? '';
        $d[$k] = is_string($v) ? trim($v) : '';
    }
    return $d;
}

function admission_error($d) {
    if (in_array('', $d, true)) return 'Please fill in all fields.';
    $date = DateTime::createFromFormat('!Y-m-d', $d['dob']);
    if (!$date || $date->format('Y-m-d') !== $d['dob'] || $date > new DateTime('today')) return 'Please enter a valid date of birth.';
    if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) return 'Please enter a valid email.';
    if (!preg_match('/^[0-9]{10}$/D', $d['mobile'])) return 'Mobile number must contain 10 digits.';
    if (!isset(COURSES[$d['course']]) || !isset(GENDERS[$d['gender']])) return 'Please choose a valid course and gender.';
    if (mb_strlen($d['student_name']) > 100 || mb_strlen($d['roll_number']) > 20 || mb_strlen($d['email']) > 150 || mb_strlen($d['address']) > 500) return 'One of the fields is too long.';
    return '';
}
