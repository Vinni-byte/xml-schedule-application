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
body {
    margin:0;
    padding:0;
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

        select {
            background-color: white;
            border: 1px solid gray;
            border-radius: 10px;
            font-size: 15px;
            padding: 2px;
            height: 35px;
        }

        label {
            color:white;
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

        .container {
            font-size: 15px;
            margin: 20px auto;
            width: fit-content;
            padding: 15px;
            width: 1300px;
            font-family: monospace;
        }

        .container table {
            border-collapse: collapse;
            width: 100%;
            /* Full width */
            border-radius: 10px;
        }

        .container th,
        .container td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .container tr:nth-child(even) {
            background-color: #f2f2f2;
            color: #0969AA;
        }


        .throom {
            padding: 10px;
            margin-right: 20px;
            text-align: center;
            font-size: 20px;
            background-color: #f2f2f2;
            color: black;
            font-weight: bold;
            border-bottom: 2px solid #333;
        }

        .inforom td {
            padding: 10px;
            text-align: center;
        }

        .inforom th {
            padding: 10px;
            text-align: center;
        }

        .tdroom {
            padding: 10px;
            border-bottom: 1px solid #ccc;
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

<form method='get' action='selfresponse.php'>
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
if (isset($_GET['rooms']) && !empty($_GET['rooms'])) {
    // Room selected
    $selected_room = $_GET['rooms'];
    $entries = $dom->getElementsByTagName('room');

    echo "<div class='container'>";
    foreach ($entries as $room) {
        if ($room->getAttribute("number") == $selected_room) {
            // Display room schedule
            $room_entries = $room->getElementsByTagName('entry');

            echo "<table class='entry'>";
            echo "<tr>";
            echo "<th class='throom'>Time</th>";
            echo "<th class='throom'>Course Name</th>";
            echo "<th class='throom'>Room" . "</th>";
            echo "<th class='throom'>Course ID" . "</th>";
            echo "<th class='throom'>Sign</th>";
            echo "<th class='throom'>Comment</th>";
            echo "<th class='throom'>Group</th>";
            echo "<th class='throom'>Type</th>";
            echo "</tr>";

            foreach ($room_entries as $entry) {
                echo "<tr class='inforom'>";
                echo "<td>" . $entry->getAttribute("starttime") . " - " . $entry->getAttribute("endtime") . "</td>";
                echo "<td>" . $entry->getAttribute("coursename") . "</td>";
                echo "<td>" . $room->getAttribute("number") . "</td>";
                echo "<td>" . $entry->getAttribute("courseid") . "</td>";
                echo "<td>" . $entry->getAttribute("sign") . "</td>";
                echo "<td>" . $entry->getAttribute("comment") . "</td>";
                echo "<td>" . $entry->getAttribute("group") . "</td>";
                echo "<td>" . $entry->getAttribute("type") . "</td>";
                echo "</tr>";
            }

            echo "</table>";
        }
    }
    echo "</div>";
}
?>
 
</body>
</html>