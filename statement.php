<?php
if (isset($_POST['stmnt'])){
    //$account_no = $_POST['acc_no'];
    $con = mysqli_connect("localhost", "root","my_root_aksh_04", "details");

    if($con){
        //echo "Connection successful";
        // Connected successfully
        // Retrieve transaction details
        //$query_select = "SELECT * FROM transaction_history WHERE Account_no='$account_no'";
        //$result_select = mysqli_query($con, $query_select);
    }
    else{
        echo "Connection failed";
    }

    $query1 = "SELECT * FROM entered_acc_no";
    $result1 = mysqli_query($con, $query1);
    $row1 = mysqli_fetch_assoc($result1);
    $acc_no=$row1['Account_No'];

    // Retrieve transaction details
    $query1 = "SELECT * FROM transaction_history_credit WHERE Account_no='$acc_no'";
    $query2 = "SELECT * FROM transaction_history_debit WHERE Account_no='$acc_no'";
    $query3 = "SELECT * FROM transfer_history WHERE From_Account_no='$acc_no' OR To_Account_no='$acc_no'";
    $result1 = mysqli_query($con, $query1);
    $result2 = mysqli_query($con, $query2);
    $result3 = mysqli_query($con, $query3);
?>



<html>
<body>
<style>
.outer1 {
      position: relative;
      width: 50%;
      height: 92%;
      top:1%;
      margin: auto;
      background-color:#555 ;
      padding: 20px;
    }

   .outer2 {
    position: relative;
    width: 60%;
    height: 62%;
    background-color: #444;
    padding: 20px;
    left: 2%;
    top: 2%;
    }

    .screen {
    position: absolute;
    top: 5%;
    left: 3.4%;
    margin: auto;
    border:0.5rem solid black;
    height: 73%;
    width: 90%;
    display: inline-block;
    background-color:#0000FF;
   }
.keypad {
    position: absolute;
    bottom:-44%;
    left: 12%;
    margin: auto;
    border-style: outset;
    height: 30%;
    width: 65%;
    background-color:black;
    }

    .keys {
    position: absolute;
    top: 2%;
    left: 17%;
    margin: auto;
    height: 86%;
    width: 70%;
    
   }

   .keypad {
    background-color: #333;
    padding: 20px;
    border-radius: 15px;
   }

.keys {
    display: inblock;
   

}

.keys input[type="button"] {
    width: 40px;
    height: 25px;
    font-size: 18px;
    border: none;
    border-radius: 10px;
    background-color: #444;
    color: white;
    cursor: pointer;
    transition: background-color 0.3s;
}

.keys input[type="button"]:hover {
    background-color: #555;
}

.keys input[type="button"]:active {
    background-color: #666;
}

.keys input[type="button"]#enter {
    height:30px;
    width:63px;
    background-color: #4CAF50;
}

.keys input[type="button"]#enter:hover {
    background-color: #45A049;
}

.keys input[type="button"]#clear {
    height:30px;
    width:63px;
    background-color: #f44336;
}

.keys input[type="button"]#clear:hover {
    background-color: #e53935;
}

.keys input[type="button"]#cancel {
    height:30px;
    width:63px;
    background-color: #ff9800;
}

.keys input[type="button"]#cancel:hover {
    background-color: #fb8c00;
}

.keys input[type="button"][disabled] {
    background-color: transparent;
    cursor: default;
}

#back{
display: inline-block;
                    position:absolute;
                    left:5%;
                    bottom:5%;
                    outline: none;
                    cursor: pointer;
                    border: 1px solid transparent;
                    text-align: center;
                    vertical-align: top;
                    width:30%;
                    background-color:#0CAFFF;
                    font-size: 15px;
                    letter-spacing: 0.16px;
                    min-height: 35px;
                    line-height: 2.29;
                    color: #fff;
                    font-weight: 500;
                    transition: background 70ms cubic-bezier(0,0,.38,.9),box-shadow 70ms cubic-bezier(0,0,.38,.9),border-color 70ms cubic-bezier(0,0,.38,.9),outline 70ms cubic-bezier(0,0,.38,.9);

}
#back:hover{
 background-color: #0353e9;

}
#stmnt {
    position: absolute;
    left: 2%;
    top: 5%;
    overflow-x:hidden;
    overflow-y:auto;
    height: 80%;
    width:95%;
    text-align:center;
    font-size:12px;
    color:white;
}
.wdr_cash {
    position: absolute;
    border: 2mm ridge rgba(211, 211, 211, 0.6); /* Light grey border */
background-color:silver;

    top: 65%;
    left: 68.4%;
    width: 28%;
    height: 2.5%;
}

.receipt_slot {
    position: absolute;
    top: 42%;
    left: 5%;
    border-radius: 3px;
    width: 200px;
    height: 5px;
    background-color: #222;
}

.atm-container {
  position: absolute;
  border: 2mm ridge rgba(211, 211, 211, 0.6); /* Light grey border */
   background-color:silver;

  top: 30%;
  left: 75%;
  width: 15%;
  height: 20%;
  
  border-radius: 25px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  perspective: 200px;
}

.atm-slot {
  position: absolute;
  top: 30%;
  left: 9%;
  border-radius: 3px;
  width: 100px;
  height: 18px;
  background-color: #222;
}

.atm-light {
  position: absolute;
  top: 25%;
  left: 9%;
  width: 100px;
  height: 10px;
  border-radius: 3px;
  background-color: #f00;
  animation: blink 1s infinite;
}

@keyframes blink {
  0%, 100% {
    background-color: #f00;
  }
  50% {
    background-color: #0f0;
  }
}

.atm-card {
  position: absolute;
  width: 90px;
  height: 120px;
  background-color: #007bff;
  border-radius: 5px;
  top: 30px; /* Initial position, partially visible */
  left: 4.5px;
  transition: all 0.7s ease;
  transform-style: preserve-3d;
  transform: rotateX(40deg);
}

.inserted {
  
  transform: translateY(-40px) rotateX(52deg); /* Move the card down and rotate back to 0deg */
}

.cash_slot{
 position:absolute;
 bottom:30%;
 left:15%;
 border-radius: 3px;
 width: 250px;
 height: 10px;
 background-color:#222;
}


.dep_cash{
position:absolute;
border: 4mm ridge rgba(211, 211, 211, 0.6); /* Light grey border */
background-color:silver;
top:83%;
left:13%;
width:70%;
height:7%;
}

@keyframes dlr {
  0% {background-color:yellow;}
  
  100% {background-color: grey;}
}
#txt{
position:absolute;
right:5%;
top:0%;
color:white;
font-family:Gill Sans ,sans-serif;
font-size:90px;

}
#txt2{
position:absolute;
right:5%;
top:23%;
color:white;

}
#txt3{
position:absolute;
right:13%;
bottom:33%;
color:white;

}
#camera
{
    width:20px;
    position:absolute ;
    height:20px;
    background-color:lightgrey;
    border-radius:50%;
    left:35%;
    top:8px;
    border-style:double ;
}

#lens
{
    width:8px;
    position:absolute ;
    height:10px;
    background-color:black;
    border-radius:50%;
    left:5.4px;
    top:4px;
    animation:two 6s infinite ;
    transform: rotateY (40deg);
  
  animation-direction: alternate;
    
    
}
@keyframes two
{
    0%
    {
        transform:rotateY (30deg);
    }
    20% {
    transform: rotateX(30deg);
  }
  
  
    40%{
      transform: rotateY(50deg);
  }
  50%{
      transform: rotateX(50deg);
  }
  
  75% {
    transform: rotateX(70deg);
  }
    100%
    {
        transform:rotateY (30deg);
    }
}
#lightt
{
    height:4px;
    width:5px;
    border-radius:50%;
    border-style:solid;
    border-color:black;
    border-width:2px;
    position:absolute ;
    top:4px;
    left:30px;
    animation: blr 0.5s infinite;
}
@keyframes blr {
  0% {background-color:white;}
  
  100% {background-color: grey;}
}

th,td{
    font-size:12px;
    text-align:center;
    color:white;

}
</style>
<div class="outer1">
         <div id="camera"><div id="lens"></div>
        <div id="lightt"></div>
    </div>
        <h1 id="txt">ATM</h1>
        <h5 id="txt2"><i>click the card for inserting your card</i></h5>
        <h3 id="txt3"><i>Receipt</i></h3>
        <div class=wdr_cash>
         <div class=receipt_slot></div>
        </div>
        <div class="atm-container">
        <img src="card.PNG" height=29px width=30px style="position:absolute;left:40%;top:2px;">
  <div class="atm-light" id="atmLight"></div>
  <div class="atm-slot">
    <div class="atm-card" id="atmCard"></div>
  </div>
</div>
              <div class="outer2">
                  
                  <div class=dep_cash> 
                  <div class=indictr></div>
                    
             <div class=cash_slot>

       </div>
       </div>
 
 <div class="screen">
<div id=stmnt>
<center>
<h1> Mini Statement </h1>
<h2> CREDIT </h2>
<table border="1">
<tr>
<th> Account Number </th>
<th> Amount </th>
<th> Date </th>
<th> Time </th>
</tr>

<?php
    // Display transaction details
    while ($row = mysqli_fetch_assoc($result1)){
?>
    <tr>
    <td> <?php echo $row['Account_No']; ?> </td>
    <td> <?php echo $row['Amount']; ?> </td>
    <td> <?php echo $row['Date']; ?> </td>
    <td> <?php echo $row['Time']; ?> </td>
    </tr>
<?php
    }
?>
</table>

<h2> DEBIT </h2>
<table border="1">
<tr>
<th> Account Number </th>
<th> Amount </th>
<th> Date </th>
<th> Time </th>
</tr>

<?php
    // Display transaction details
    while ($row = mysqli_fetch_assoc($result2)){
?>
    <tr>
    <td> <?php echo $row['Account_No']; ?> </td>
    <td> <?php echo $row['Amount']; ?> </td>
    <td> <?php echo $row['Date']; ?> </td>
    <td> <?php echo $row['Time']; ?> </td>
    </tr>
<?php
    }
?>
</table>

<h2> TRANSFER </h2>
<table border="1">
<tr>
<th> FROM-Account Number </th>
<th> TO-Account Number </th>
<th> Amount </th>
<th> Date </th>
<th> Time </th>
</tr>

<?php
    // Display transaction details
    while ($row = mysqli_fetch_assoc($result3)){
?>
    <tr>
    <td> <?php echo $row['From_Account_No']; ?> </td>
    <td> <?php echo $row['To_Account_No']; ?> </td>
    <td> <?php echo $row['Amount']; ?> </td>
    <td> <?php echo $row['Date']; ?> </td>
    <td> <?php echo $row['Time']; ?> </td>
    </tr>
<?php
    }
?>
</table>
</center>
<br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

</div>
<button type=button id=back onclick="backtohome()">🢀</button>
</div>
 <div class=keypad>
    <div class=keys>
     <input type="button" value="1" onclick="appendValue('1')">
     &nbsp&nbsp&nbsp&nbsp<input type="button" value="2" onclick="appendValue('2')">
     &nbsp&nbsp&nbsp&nbsp<input type="button" value="3" onclick="appendValue('3')">
     &nbsp&nbsp&nbsp&nbsp<input type="button" id=enter value="enter">
    <br> <br>

    <input type="button"  value="4" onclick="appendValue('4')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="5" onclick="appendValue('5')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="6" onclick="appendValue('6')">
    &nbsp&nbsp&nbsp&nbsp<input type="button" id=clear value="clear" onclick="clearValue()">
    <br> <br>

    <input type="button"  value="7" onclick="appendValue('7')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="8" onclick="appendValue('8')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="9" onclick="appendValue('9')">
    &nbsp&nbsp&nbsp&nbsp<input type="button" id=cancel value="cancel">
    <br> <br>

    <input type="button" value=" " onclick="appendValue(' ')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="0" onclick="appendValue('0')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value=" " onclick="appendValue(' ')">
</div>
</div>
</div>

<script>
const atmCard = document.getElementById('atmCard');
const atmLight = document.getElementById('atmLight');
let cardInserted = false;

atmCard.addEventListener('click', () => {
  if (!cardInserted) {
    insertCard();
  }
});

atmCard.addEventListener('dblclick', (event) => {
  event.preventDefault(); // Prevent the single click action
  ejectCard();
});

function insertCard() {
  atmLight.style.animation = 'none'; // Stop the blinking animation
  atmLight.style.backgroundColor = '#0f0'; // Turn light green
  atmCard.classList.add('inserted');
  cardInserted = true;
}

function ejectCard() {
  atmLight.style.animation = 'blink 1s infinite'; // Restart the blinking animation
  atmLight.style.backgroundColor = '#f00'; // Turn light red
  atmCard.classList.remove('inserted');
  cardInserted = false;
}

function backtohome() {
    window.location.href = 'ddiv7.php';
}
</script>
</body>
</html>

<?php
}
?>