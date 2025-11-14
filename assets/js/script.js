function confirmDelete(){
    return confirm("Are you sure you want to delete this?");
}

function searchTable(inputId, tableId){
    let input = document.getElementById(inputId);
    let filter = input.value.toUpperCase();
    let table = document.getElementById(tableId);
    let rows = table.getElementsByTagName("tr");

    for (let i = 1; i < rows.length; i++) {
        let td = rows[i].getElementsByTagName("td")[1];
        if (td) {
            let txt = td.textContent || td.innerText;
            rows[i].style.display = txt.toUpperCase().includes(filter) ? "" : "none";
        }
    }
}
