<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PYD Admin Panel</title>

<link rel="stylesheet" href="style.css">

<style>
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th,table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

table th{
    background:#0d6efd;
    color:white;
}

button{
    padding:6px 12px;
    margin:2px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.view{
    background:#198754;
    color:white;
}

.delete{
    background:#dc3545;
    color:white;
}

.search{
    width:100%;
    padding:10px;
    margin:20px 0;
}

.count{
    background:#0d6efd;
    color:white;
    padding:10px;
    border-radius:5px;
    width:220px;
    margin-bottom:20px;
}
</style>

</head>
<body>

<div class="container">

<h2>PYD Registration - Admin Panel</h2>

<div class="count">
Total Registrants :
<span id="total">0</span>
</div>

<input
type="text"
id="search"
class="search"
placeholder="Search by Full Name..."
>

<table>

<thead>

<tr>

<th>#</th>
<th>Full Name</th>
<th>Age</th>
<th>Zone/GKK</th>
<th>Workshop</th>
<th>Shirt Size</th>
<th>Action</th>

</tr>

</thead>

<tbody id="registrationTable">

</tbody>

</table>

</div>

<script>

let registrations =
JSON.parse(localStorage.getItem("registrations")) || [];

const table =
document.getElementById("registrationTable");

const total =
document.getElementById("total");

function display(data){

table.innerHTML="";

total.innerHTML=data.length;

if(data.length==0){

table.innerHTML=
"<tr><td colspan='7'>No Registrations Yet.</td></tr>";

return;

}

data.forEach((r,index)=>{

table.innerHTML +=`

<tr>

<td>${index+1}</td>

<td>${r.fullname}</td>

<td>${r.age}</td>

<td>${r.zone}</td>

<td>${r.workshop}</td>

<td>${r.shirt}</td>

<td>

<button
class="view"
onclick="viewRecord(${index})">

View

</button>

<button
class="delete"
onclick="deleteRecord(${index})">

Delete

</button>

</td>

</tr>

`;

});

}

display(registrations);

function deleteRecord(index){

if(confirm("Delete this registration?")){

registrations.splice(index,1);

localStorage.setItem(

"registrations",

JSON.stringify(registrations)

);

display(registrations);

}

}

function viewRecord(index){

let r=registrations[index];

alert(

"FULL NAME : "+r.fullname+

"\n\nAGE : "+r.age+

"\n\nZONE : "+r.zone+

"\n\nGKK : "+r.gkk+

"\n\nCONTACT : "+r.contact+

"\n\nPARENT : "+r.guardian+

"\n\nPARENT CONTACT : "+r.guardianContact+

"\n\nFOOD : "+r.food+

"\n\nALLERGIES : "+r.allergies+

"\n\nWORKSHOP : "+r.workshop+

"\n\nSHIRT SIZE : "+r.shirt

);

}

document.getElementById("search")

.addEventListener("keyup",function(){

let value=this.value.toLowerCase();

let filtered=registrations.filter(r=>{

return r.fullname

.toLowerCase()

.includes(value);

});

display(filtered);

});

</script>

</body>
</html>