// Simple JS for alerts, confirmations, and table filtering

// Confirm before delete (if you implement delete later)
function confirmDelete(){
    return confirm("Are you sure you want to delete this record?");
}

// Filter table by search input
function filterTable(inputId, tableId){
    let input = document.getElementById(inputId);
    let filter = input.value.toUpperCase();
    let table = document.getElementById(tableId);
    let tr = table.getElementsByTagName("tr");

    for(let i=1; i<tr.length; i++){
        let tdArr = tr[i].getElementsByTagName("td");
        let show = false;
        for(let j=0; j<tdArr.length; j++){
            if(tdArr[j].innerText.toUpperCase().indexOf(filter) > -1){
                show = true;
                break;
            }
        }
        tr[i].style.display = show ? "" : "none";
    }
}

// Simple alert message function
function showAlert(message, type="success"){
    let alertBox = document.createElement("div");
    alertBox.innerText = message;
    alertBox.style.position = "fixed";
    alertBox.style.top = "20px";
    alertBox.style.right = "20px";
    alertBox.style.padding = "15px";
    alertBox.style.backgroundColor = type==="success" ? "#28a745" : "#dc3545";
    alertBox.style.color = "#fff";
    alertBox.style.borderRadius = "5px";
    alertBox.style.boxShadow = "0 0 8px rgba(0,0,0,0.2)";
    document.body.appendChild(alertBox);
    setTimeout(()=>{ alertBox.remove(); }, 3000);
}
