document.getElementById("signUpForm").addEventListener("submit",function(e){
    let valid=true;

    const username=document.getElementById("username").value.trim();
    const firstName=document.getElementById("firstName").value.trim();
    const secondName=document.getElementById("secondName").value.trim();
    const email=document.getElementById("email").value.trim();
    const password=document.getElementById("password").value.trim();
    const confirmPassword=document.getElementById("confirmPassword").value.trim();

    if(username===""){
        document.getElementById("usernameError").textContent="Enter an username";
    }
})