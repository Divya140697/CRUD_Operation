document.querySelector("form").addEventListener("submit", function(e){
    let contact = document.querySelector("input[name='contact']").value;
    if(contact.length != 10){
        alert("Enter valid number");
        e.preventDefault();
    }
});