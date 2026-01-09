function validateForm() {
    let inputs = document.querySelectorAll("input, select");
    for (let i = 0; i < inputs.length; i++) {
        if (inputs[i].value === "") {
            alert("Please fill in all fields!");
            return false;
        }
    }
    return true;
}
