// ==================own validation create =====================


//============== Helper function ========
function showError(id, msg) {
    document.getElementById(id).innerText = msg;
}
function clearError(id) {
    document.getElementById(id).innerText = "";
}

//---------------------------add Registration part validation---------------------
let regemailExistsFlag = false;
let regphExistsFlag = false;


//-----------------------------------------Full name-------------------------------------------
let fullname = document.getElementById("fullname");

if (fullname) {
    fullname.addEventListener("input", function () {
        this.value = this.value.toUpperCase();
        this.value = this.value.replace(/[^A-Z ]/g, '');

        if (this.value.length > 30) {
            this.value = this.value.slice(0, 30);
        }

        if (this.value.trim() === "") {
            showError("fullnameError", "Full Name is required");
        }
        else if (this.value.length < 2) {
            showError("fullnameError", "Full name must be exactly 2 character");
        }
        else {
            clearError("fullnameError");
        }
    });
}

//------------------------------Email----------------------------

let email = document.getElementById("email");

if (email) {
    email.addEventListener("input", function () {
        this.value = this.value.toUpperCase();
        this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');

        if (this.value.length > 30) {
            this.value = this.value.slice(0, 30);
        }

        if (this.value.trim() === "") {
            showError("emailError", "Email is required");
        }
        else if (this.value.length < 3) {
            showError("emailError", "Minimum 3 characters required");
        }
        else {
            clearError("emailError");
        }
    });
}

//------------------------------Phone----------------------------

let phone = document.getElementById("phone");

if (phone) {
    phone.addEventListener("input", function () {
        this.value = this.value.replace(/[^0-9]/g, '');

        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }

        if (this.value.trim() === "") {
            showError("phoneError", "Phone number is required");
        }
        else if (this.value.length !== 10) {
            showError("phoneError", "Phone must be 10 digits");
        }
        else {
            clearError("phoneError");
        }
    });
}
//------------------------------Password----------------------------

let password = document.getElementById("password");

if (password) {
    password.addEventListener("input", function () {
        this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');

        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }

        if (this.value.trim() === "") {
            showError("passwordError", "Password is required and formated is like abc1234");
        }
        else if (this.value.length < 6) {
            showError("passwordError", "Minimum 6 characters required");
        }
        else {
            clearError("passwordError");
        }
    });
}
//------------------------------Confirm Password----------------------------

let Cpassword = document.getElementById("Cpassword");

if (Cpassword) {
    Cpassword.addEventListener("input", function () {
        
        this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');

        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }

        let pass = document.getElementById("password").value;

        if (this.value.trim() === "") {
            showError("cpasswordError", "Confirm password is required");
        }
        else if (this.value !== pass) {
            showError("cpasswordError", "Password does not match");
        }
        else {
            clearError("cpasswordError");
        }
    });
}
//------------------add submit ----------------
let registrationForm = document.getElementById("registrationForm");

if (registrationForm) {
    registrationForm.addEventListener("submit", function (e) {
        let v = true;

        function check(id, error, msg) {
            let v1 = document.getElementById(id).value.trim();
            if (v1 == "") {
                showError(error, msg);
                v = false;
            }
        }

        check("fullname", "fullnameError", "Enter full name here");
        check("email", "emailError", "Enter valid email");
        check("phone", "phoneError", "Enter phone number");
        check("password", "passwordError", "Enter password and formated is like strong");
        check("Cpassword", "cpasswordError", "Confirm your password");

        if (!v) {
            e.preventDefault();
        }
    });
}


// ====================================LOGIN====================================
//------------------------------Email----------------------------

let lemail = document.getElementById("lemail");

if (lemail) {
    lemail.addEventListener("input", function () {
        this.value = this.value.toUpperCase();
        this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');

        if (this.value.length > 30) {
            this.value = this.value.slice(0, 30);
        }

        if (this.value.trim() === "") {
            showError("lemailError", "Email is required");
        }
        else if (this.value.length < 3) {
            showError("lemailError", "Minimum 3 characters required");
        }
        else {
            clearError("lemailError");
        }
    });
}
//------------------------------Password----------------------------

let lpassword = document.getElementById("lpassword");

if (lpassword) {
    lpassword.addEventListener("input", function () {
        
        this.value = this.value.replace(/[^a-zA-Z0-9@._]/g, '');

        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }

        if (this.value.trim() === "") {
            showError("lpasswordError", "Password is required");
        }
        else if (this.value.length < 6) {
            showError("lpasswordError", "Minimum 6 characters required");
        }
        else {
            clearError("lpasswordError");
        }
    });
}
//------------------Login submit ----------------
let loginForm = document.getElementById("loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", function (e) {
        let v = true;

        function check(id, error, msg) {
            let v1 = document.getElementById(id).value.trim();
            if (v1 == "") {
                showError(error, msg);
                v = false;
            }
        }
        check("lemail", "lemailError", "Enter valid email");
        check("lpassword", "lpasswordError", "Enter password");
        if (!v) {
            e.preventDefault();
        }
    });
}
