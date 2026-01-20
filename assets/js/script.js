// (client-side)
function validateLoginForm() {
    const username = document.forms["loginForm"]["username"].value;
    const password = document.forms["loginForm"]["password"].value;
    if (username === "" || password === "") {
        alert("Username and password are required!");
        return false;
    }
    return true;
}
// registration form
function validateRegisterForm() {
    const username = document.forms["registerForm"]["username"].value;
    const email = document.forms["registerForm"]["email"].value;
    const password = document.forms["registerForm"]["password"].value;
    if (username === "" || email === "" || password === "") {
        alert("All fields are required!");
        return false;
    }
    if (!email.includes("@")) {
        alert("Invalid email!");
        return false;
    }
    return true;
}
