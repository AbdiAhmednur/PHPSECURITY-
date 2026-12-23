<?php

$role = "writer"; 
if ($role === "writer") : 
    header("location: dashboard.php"); 
    exit; 

endif; 
 echo "admin logic here"; 

 exit; 


 // alot of users could exploit the code by changing the role to admin and gaining access to the admin dashboard. 
 // somme hackers could use --include to include files and gain access to the admin dashboad. 
 // they can also use postman and bursuit to send requests to the server and gain assess to the admin dashboard. 
 // right after the header function, you should always use exit to stop the script from executing. 
 





?>