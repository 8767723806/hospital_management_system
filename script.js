// ✅ Confirm before deleting (if you add delete buttons in future)
function confirmDelete() {
    return confirm("Are you sure you want to delete this record?");
}

// ✅ Toggle password visibility on login/registration forms
function togglePassword(id) {
    const field = document.getElementById(id);
    if (field.type === "password") {
        field.type = "text";
    } else {
        field.type = "password";
    }
}

// ✅ Basic form validation example (customizable)
function validateDoctorForm() {
    const name = document.forms["doctorForm"]["name"].value;
    const email = document.forms["doctorForm"]["email"].value;
    const phone = document.forms["doctorForm"]["phone"].value;

    if (name === "" || email === "" || phone === "") {
        alert("Please fill in all required fields.");
        return false;
    }

    if (!/^\d{10}$/.test(phone)) {
        alert("Enter a valid 10-digit phone number.");
        return false;
    }

    return true;
}

// ✅ Success message auto-hide
window.onload = function () {
    const messages = document.querySelectorAll('.success, .error');
    messages.forEach(msg => {
        setTimeout(() => {
            msg.style.display = 'none';
        }, 4000);
    });
};
