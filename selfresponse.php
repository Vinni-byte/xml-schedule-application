<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #FEFBF8;
        }

        #navbar {
            background-color: #313538;
            overflow: hidden;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        #navbar form {
            display: flex;
            align-items: center;
        }

        #navbar label {
            color: white;
            margin-right: 10px;
        }

        #navbar input[type="text"],
        #navbar select {
            background-color: white;
            border: none;
            border-radius: 5px;
            padding: 8px;
            margin-right: 10px;
        }

        #navbar select {
            width: 150px;
        }

        .mainsite {
            text-align: center;
            padding: 20px;
        }

        .mainsite h1 {
            font-weight: bold;
            letter-spacing: 1;
            font-family: Bebas Neue;
            margin: 5px;
        }

        .mainsite h3 {
            font-weight: bold;
            letter-spacing: 1;
            font-family: Bebas Neue;
            margin: 5px;
        }

        .mainsite h4 {
            font-weight: bold;
            letter-spacing: 1;
            font-family: Bebas Neue;
            text-decoration: underline 1px black;
            margin: 5px;
        }

        #navbar button {
            background-color: white;
            color: black;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            border: 2px solid gray;
        }

        #navbar button:hover {
            background-color: #E5E4E3;
        }

        select {
            background-color: white;
            border: 1px solid gray;
            border-radius: 10px;
            font-size: 15px;
            padding: 2px;
            height: 35px;
        }

        label {
            font-size: 25px;
        }

        input {
            font-size: 15px;
            padding: 2px;
            height: 35px;
            background-color: white;
            border-radius: 10px;
            padding: 5px;
            margin-right: 2vw;
        }

        #navbar .logo {
            display: flex;
            align-items: center;
        }

        #navbar .logo svg {
            height: auto;
        }

        .coursed {
            font-family: Bebas Neue;
            padding: 15px;
            color: #0969aa;
            margin: 0 auto;
            background-color: white;
            border: 1px solid gray;
            text-align: center;
            width: 500px;
      
        }

        .coursehp {
            font-size:20px;
            font-family: Bebas Neue;
            color: #0969aa;
            text-align: center;
            margin-bottom: 10px;
            margin-top:10px;
          
            
        }

        .period {
            font-family: Bebas Neue;
            border-bottom: 1px solid #E5E4E3;
            padding: 10px 0;
        }
        .dropdown {
         display: inline-block;
     }

   
     .dropdown-content {
        box-shadow: 0px 8px 5px 0px gray;
         display: none;
         position: absolute;
        text-align:center;
         background-color: white;
         border-radius: 10px;
        
     }

   
     .dropdown-content a {
         color:black;
         padding: 10px;
         text-decoration: none;
         display: block;
         transition: .2s ease-in-out;
     }

     
     .dropdown-content a:hover {
         background-color: #d3d3d3;
         border-radius: 15px;
         color: black;
     }

        .dropbtn {
            background-color: white;
            border: 1px solid white;
            border-radius: 10px;
            padding: 10px;
            font-size: 14px;
            transition: ease-in-out .5s;
        }
   
   
 
    
    </style>
    <script>
            document.addEventListener("DOMContentLoaded", function() {
            var dropdownContent = document.getElementById("dropdownContent");
            var dropbtn = document.querySelector(".dropbtn-script");
            
            dropbtn.addEventListener("click", function() {
                if (dropdownContent.style.display === "none") {
                dropdownContent.style.display = "block";
                } else {
                dropdownContent.style.display = "none";
                }
            });
            });
    </script>
</head>
<body>
<div id="navbar">
<a href="selfresponse.php">

   
<div class="logo">
    <svg width="200" height="50" xmlns="http://www.w3.org/2000/svg">
        <defs>
            <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                <stop offset="100%" style="stop-color:white;stop-opacity:1" />
            </linearGradient>
        </defs>
        <g id="svg-swing">
            <text x="16" y="40" font-family="Bebas Neue" font-size="30" fill="url(#gradient)" font-weight="bold" letter-spacing="1">LÄXAN</text>
        </g>
    </svg>
</div>
</a>
    <form method='get' action='selfresponse.php'>
    <label for="course">Course</label>
    <input type="text" name="course" placeholder="Select Course...">
</form>

<div class="dropdown">
                <button class="dropbtn-script">Personal</button>
                <div class="dropdown-content" id="dropdownContent">
                    <?php
                    $xml = file_get_contents("https://wwwlab.webug.se/examples/XML/scheduleservice/staff/");
                    $dom = new DomDocument;
                    $dom->preserveWhiteSpace = FALSE;
                    $dom->loadXML($xml);

                    $staff = $dom->getElementsByTagName('staff');
                    foreach ($staff as $staffs){
                        echo "<a href='staff.php?fname=".$staffs->getAttribute("fname")."&lname=".$staffs->getAttribute("lname")."'>".$staffs->getAttribute("fname")." ".$staffs->getAttribute("lname")."</a>";
                    }
                    ?>
                </div>  
                </div>


                <form method='get' action='room.php'>
    <label for="room">Room</label>
    <select name='rooms'> >
        <option value=''>Select Room...</option>
        <?php
            $xml = file_get_contents('https://wwwlab.webug.se/examples/XML/scheduleservice/rooms/');
            $dom = new DomDocument;
            $dom->preserveWhiteSpace = FALSE;
            $dom->loadXML($xml);

            $rooms = $dom->getElementsByTagName('room');
            foreach ($rooms as $room) {
                echo "<option value='" . $room->getAttribute("number") . "'";
                if (isset($_GET['rooms']) && $_GET['rooms'] == $room->getAttribute("number")) {
                    echo " selected";
                }
                echo ">";
                echo $room->getAttribute("number");
                echo "</option>";
            }
        ?>
    </select>
    <button type='submit'>Search</button> 
</form>




</div>



<?php
if (isset($_GET['course']) && !empty($_GET['course'])) {
    // Course selected
    $kurs = urlencode($_GET['course']); 
    $xml_courses = file_get_contents("https://wwwlab.webug.se/examples/XML/scheduleservice/courses/?namesearch=".$kurs);
    $dom_courses = new DomDocument;
    $dom_courses->preserveWhiteSpace = FALSE;
    $dom_courses->loadXML($xml_courses);

    $courses = $dom_courses->getElementsByTagName('course');

    echo "<div class='container'>";
    foreach ($courses as $course) {
        // Display course details
        echo "<div class='coursehp'>";
        echo  $course->getAttribute("name") . " " . "HP: " . $course->getAttribute("hp") . " " . $course->getAttribute("id");
        echo "</div>";
        echo "<div class='coursed'>";

        // Get the programs node from the current course
        $programsNode = $course->getElementsByTagName('programs')->item(0);

        if ($programsNode) {
            // Iterate over each 'period' directly under 'programs'
            $periods = $programsNode->getElementsByTagName('period')->item(0);
            if ($periods) {
                foreach ($periods->getElementsByTagName('period') as $period) {
                    $studentCount = $period->hasAttribute("studentcount") ? $period->getAttribute("studentcount") : "None";
                    $periodID = $period->hasAttribute("id") ? $period->getAttribute("id") : "None";
                    $periodName = $period->hasAttribute("name") ? $period->getAttribute("name") : "None";

                    echo "<div class='period'>";
                    echo "Students: " . $studentCount . "<br>";
                    echo "Period Name: " . $periodName . "<br>";
                    echo "Period ID: " . $periodID . "<br>";
                    echo "</div>";
                }
            }

            // Check if there are no periods associated with the programs
            if (!$periods || $periods->getElementsByTagName('period')->length === 0) {
                echo "No periods found for this course.<br>";
            }
        } else {
            echo "No programs node found for this course.<br>";
        }

        echo "</div>"; // end of .coursed
    }
    echo "</div>"; // end of .container
}

else {
    // Main page content
    echo "<div class='mainsite'>";
    echo "<h1 style='font-size:100px;'> Välkommen </h1> ";
    echo "<h3 style='font-size:70px;'> Till </h3>";
    echo "<h4 style='font-size:60px;'> LÄXAN </h4> ";
    echo "</div>";
}
?>




</body>
</html>
