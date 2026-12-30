
// Display current date and time
function showDateTime() {
    let now = new Date();
    document.getElementById("dateTime").innerHTML =
        "Current Date and Time: " + now.toLocaleString();
}

showDateTime();

// Show college information on button click
document.getElementById("infoBtn").addEventListener("click", function() {
    document.getElementById("collegeInfo").hidden = false;
});
