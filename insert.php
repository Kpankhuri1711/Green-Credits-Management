 <?php
 $username=$_post['name']
 $eid = $_post['email id']
 $dob = $_post['date of birth']
 $sid = $_post['student id number']
 $institutename = $_post['instituion name']
 $cname = $_post['course']
 $phone = $_post['phone number']
 if(!empty($username)|| !empty($eid)|| !empty($dob)|| !empty($sid)|| !empty($institutename)|| !empty($cmane)|| !empty($phone)){
    $host="localhost";
    $dbUsername="root";
    $dbeid="";
    $dbmane="login details2";
    $conn =new mysqli($host,$dbUsername,$dbeid,$dbname);
    if(mysqli_connect_error() ){
        die('Connect Error('.mysqli_connect_errno().')'.mysqli_connect_error());
    }
    else{
        $SELECT ="SELECT email From register Where email=? Limit 1";
        $INSERT ="INSERT Into reister (username, eid, dob,sid, institutena, cname, phone) values (?,?,?,?,?,?,?)";
        $stmt = $conn->prepare($SELECT);
        $stmt ->bind_param("s", $email);
        $stmt ->execute();
        $stmt -> bind_result($email);
        $stmt -> store_result();
        $rnum= $stmt->num_rows;
        if($rnum==0){
            $stmt-> close();
            $stmt= $conn->prepare($INSERT);
            $stmt ->bind_pharam("ssisssi",$username,$eid,$dob,$sid,$institutename,$cname,$phone);
            $stmt->execute();
            echo "New record inserted successfully";        
        }
        else{
            echo "Someone already registered using this email";
        }
        $stmt -> close();
        $conn ->close();

    }
 }

 
 else{
    echo "All fields are required";
    die();
 }
 ?>