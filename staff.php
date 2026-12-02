<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedule Service</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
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

        #navbar .logo {
            display: flex;
            align-items: center;
        }

        #navbar .logo svg {
            height: auto;
        }

        form {
            display: flex;
            align-items: center;
        }

        label {
            color: white;
            margin-right: 10px;
            font-size: 16px;
        }

        input[type="text"],
        select {
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 8px;
            margin-right: 10px;
            font-size: 14px;
        }

        select {
            width: 150px;
        }

        button {
            background-color: #fff;
            color: #000;
            border: none;
            border-radius: 5px;
            padding: 10px 20px;
            cursor: pointer;
            border: 2px solid gray;
            font-size: 14px;
        }

        button:hover {
            background-color: #E5E4E3;
        }

        .container {
            margin: 20px auto;
            width: 90%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #313538;
            color: white;
            font-size: 16px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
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
            var dropbtn = document.querySelector(".dropbtn-85");
            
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
    <form method='post' action='selfresponse.php'>
        <label for="course">Course</label>
        <input type="text" name="course" placeholder="Select Course...">
    </form>
    
    <div class="dropdown">
                <button class="dropbtn-85">Personal</button>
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
            
            if(isset($_GET['fname'])&& isset($_GET['lname'])) {
                $staffFirstname=$_GET['fname'];
                $staffLastname=$_GET['lname'];
                $xml = file_get_contents("https://wwwlab.webug.se/examples/XML/scheduleservice/staff/?fname=".$staffFirstname."&lname=".$staffLastname);
            }
            else if (isset($_GET['fname'])&& empty($_GET['lname'])) {
                $staffFirstname=$_GET['fname'];
                $xml = file_get_contents("https://wwwlab.webug.se/examples/XML/scheduleservice/staff/?fname=".$staffFirstname);
            }
            else if (isset($_GET['lname']) && empty($_GET['fname'])) {
                $staffLastname=$_GET['lname'];
                $xml = file_get_contents("https://wwwlab.webug.se/examples/XML/scheduleservice/staff/?lname=".$staffLastname);
            }
            else {
                $staffFirstname=$_GET['fname'];
                $staffLastname=$_GET['lname'];
                $xml = file_get_contents("https://wwwlab.webug.se/examples/XML/scheduleservice/staff/?fname=".$staffFirstname."&lname=".$staffLastname);
            }
            
            $dom = new DomDocument;
            $dom->preserveWhiteSpace = FALSE;
            $dom->loadXML($xml);
            
            $staffList= $dom->getElementsByTagName('stafflist');
            foreach ($staffList AS $teachers) {
                if ($teachers->nodeName=="stafflist") {
                    foreach ($teachers->childNodes AS $teacher) {
                        echo "<table>";
                        echo "<tr>";
                        echo "<th colspan='2'>Staff Information</th>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>Name</td>";
                        echo "<td>" . $teacher->getAttribute("fname") . " " . $teacher->getAttribute("lname") . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>ID</td>";
                        echo "<td>" . $teacher->getAttribute("id") . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>Title</td>";
                        echo "<td>" . $teacher->getAttribute("title") . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>Department</td>";
                        echo "<td>" . $teacher->getAttribute("department") . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>Birth Year</td>";
                        echo "<td>" . $teacher->getAttribute("birthyear") . "</td>";
                        echo "</tr>";
                        echo "<tr>";
                        echo "<td>Telephone Number</td>";
                        echo "<td>" . $teacher->getAttribute("telnr") . "</td>";
                        echo "</tr>";
                        echo "</table>";
                    }
                }
                echo "</div>";
            }
            ?>

</body>
</html>
