<?php 
/**
 * User Management Class
 * 
 * Handles user registration, authentication, and profile management
 * Provides methods for user creation, email validation, and login functionality
 * 
 * @file Users.php
 * @version 1.0
 * @author tejendra
 */

/**
 * Users Class
 * Manages user data and database operations
 */
class Users{
    /** @var PDO $pdo Database connection object */
    private $pdo;
    
    /** @var string $first_name User's first name */
    private string $first_name;
    
    /** @var string $last_name User's last name */
    private string $last_name;
    
    /** @var string $email User's email address */
    private string $email;
    
    /** @var string $country_code User's country code (e.g., +91, +1) */
    private string $country_code;
    
    /** @var string $phone User's phone number */
    private string $phone;
    
    /** @var string $password Hashed password */
    private string $password;

    /**
     * Constructor - Initialize User object with provided data
     * 
     * @param PDO $pdo Database connection object
     * @param string $first_name User's first name
     * @param string $last_name User's last name
     * @param string $email User's email address
     * @param string $country_code Country code (default: "+91")
     * @param string $phone User's phone number
     * @param string $password Hashed password
     */
    public function __construct($pdo,string $first_name,
                                string $last_name,
                                string $email,
                                string $country_code="+91",
                                string $phone,
                                string $password){
        $this->pdo=$pdo;                            
        $this->first_name=$first_name;
        $this->last_name=$last_name;
        $this->email=$email;
        $this->country_code=$country_code;
        $this->phone=$phone;
        $this->password=$password;
    }
    
    /**
     * Check if email already exists in database
     * 
     * @param string $email Email address to check
     * @return bool True if email exists, false otherwise
     */
    public function emailExist($email):bool{
        $stmt=$this->pdo->prepare("select * from user where email=?");
        $stmt->execute([$email]);
        $user=$stmt->fetch(PDO::FETCH_ASSOC);

       return $user ? true : false;

    }

    /**
     * Insert new user into database
     * 
     * Checks if email already exists before insertion
     * Throws exception if user already exists
     * 
     * @return bool True on successful insertion, false on failure
     * @throws Exception If user email already exists
     * @throws PDOException If database error occurs
     */
    public function  insertUser():bool{
          $stmt=$this->pdo->prepare("insert into user (first_name,last_name,email,country_code,phone,password) VALUES (?,?,?,?,?,?)");
          try{
            
            if($this->emailExist($this->email)){
                throw new Exception("User already exist");
                return false;
                
            }
            else{
                $stmt->execute([$this->first_name,
                                $this->last_name,
                                $this->email,
                                $this->country_code,
                                $this->phone,
                                $this->password]);  
        /**
         * Authenticate user login
         * 
         * Verifies email exists and password matches hashed password
         * Creates session on successful authentication
         * 
         * @param PDO $pdo Database connection object
         * @param string $email User's email address
         * @param string $password Plain text password to verify
         * @return bool True if login successful, false otherwise
         */
                                return true;
            }

          }
          catch(PDOException $e){
            echo "Insert failed";
            return false;
          }
        }
 
        public static function login($pdo,$email, $password):bool{
            $stmt=$pdo->prepare("select * from user where email=?");
        /**
         * Retrieve current user data from session
         * 
         * @param PDO $pdo Database connection object
         * @return array|false User data from database or false if not in session
         */
            $stmt->execute([$email]);
            $user=$stmt->fetch(PDO::FETCH_ASSOC);
            
            if($user && password_verify($password,$user['password'])){

                $_SESSION['user']=$user;
                    return true;
            }
            else return false;
            
        }
        public static function getUser($pdo){
            if(isset($_SESSION['user'])){
                $stmt=$pdo->prepare("select * from user where user_id=?");
                $stmt->execute([$_SESSION['user']['user_id']]);
                $user=$stmt->fetch();
                return $user;
            }
            else{
                return false;
            }
        }


}