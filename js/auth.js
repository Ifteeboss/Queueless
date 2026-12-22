
// Show message on the page
function showMessage(message)
{
    let messageElement = document.getElementById("message");

    if(messageElement != null)
    {
        messageElement.textContent = message;
    }
}


// Show login error message
let url = new URLSearchParams(window.location.search);

let error = url.get("error");

if(error == "empty")
{
    showMessage("Please enter your email or phone and password.");
}
else if(error == "invalid")
{
    showMessage("Invalid email, phone, or password.");
}
else if(error == "failed")
{
    showMessage("Login failed. Please try again.");
}
else if(error == "blocked")
{
    showMessage("Your account has been blocked. Contact Superadmin.");
}


// Show provider fields when provider is selected
let roleButtons = document.getElementsByName("role");

let providerFields = document.getElementById("providerFields");


// Function to show or hide provider fields
function updateProviderFields()
{
    if(providerFields == null)
    {
        return;
    }

    let isProvider = false;

    for(let i = 0; i < roleButtons.length; i++)
    {
        if(roleButtons[i].value == "provider" && roleButtons[i].checked)
        {
            isProvider = true;
        }
    }

    if(isProvider)
    {
        providerFields.classList.remove("hidden");
    }
    else
    {
        providerFields.classList.add("hidden");
    }
}


// Check when user selects a role
for(let i = 0; i < roleButtons.length; i++)
{
    roleButtons[i].addEventListener("change", updateProviderFields);
}

// Run when page loads
updateProviderFields();


// Show or hide password
let toggleButtons = document.querySelectorAll(".toggle-pass");

for(let i = 0; i < toggleButtons.length; i++)
{
    toggleButtons[i].addEventListener("click", function()
    {
        let targetID = this.getAttribute("data-target");

        let passwordInput = document.getElementById(targetID);

        if(passwordInput != null)
        {
            if(passwordInput.type == "password")
            {
                passwordInput.type = "text";
                this.textContent = "Hide";
            }
            else
            {
                passwordInput.type = "password";
                this.textContent = "Show";
            }
        }
    });
}


// Check password strength
let passwordInput = document.getElementById("password");

let strengthBar = document.getElementById("strengthBar");

if(passwordInput != null && strengthBar != null)
{
    passwordInput.addEventListener("input", function()
    {
        let passwordLength = passwordInput.value.length;

        if(passwordLength < 4)
        {
            strengthBar.style.width = "20%";
        }
        else if(passwordLength < 8)
        {
            strengthBar.style.width = "50%";
        }
        else
        {
            strengthBar.style.width = "100%";
        }
    });
}
