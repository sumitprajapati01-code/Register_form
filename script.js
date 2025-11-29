function data(){
    const name = document.getElementById('name').value.trim();
    const enroll = document.getElementById('enroll').value.trim();
    const contact = document.getElementById('contact').value.trim();
    let msg="";
    if (!name || !enroll || !contact) {
        alert("Please fill all fields.");
        return false;
    }
    else if(!/^[A-Za-z\s]+$/.test(name)){
        msg ="Name should contain only letter";
        return false;
    } 
    else {
        alert("Form is submitted successfully!");
        return true;
    }
}
