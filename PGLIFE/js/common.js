const API = {
    auth: "http://localhost:4001",
    users: "http://localhost:4002"
};

const STORAGE_KEY = "pgLifeAuth";

const getStoredAuth = () => {
    try {
        return JSON.parse(localStorage.getItem(STORAGE_KEY));
    } catch (err) {
        return null;
    }
};

const setStoredAuth = (payload) => {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
};

const clearStoredAuth = () => {
    localStorage.removeItem(STORAGE_KEY);
};

const updateNav = () => {
    const auth = getStoredAuth();
    const guestItems = document.querySelectorAll(".nav-guest");
    const authItems = document.querySelectorAll(".nav-auth");
    const nameEl = document.getElementById("nav-user-name");

    if (auth && auth.user) {
        guestItems.forEach((el) => el.classList.add("d-none"));
        authItems.forEach((el) => el.classList.remove("d-none"));
        if (nameEl) {
            nameEl.textContent = auth.user.fullName || auth.user.email || "User";
        }
    } else {
        guestItems.forEach((el) => el.classList.remove("d-none"));
        authItems.forEach((el) => el.classList.add("d-none"));
    }
};

const handleLogout = () => {
    const logout = document.getElementById("logout-link");
    if (!logout) return;
    logout.addEventListener("click", (event) => {
        event.preventDefault();
        clearStoredAuth();
        updateNav();
        alert("Logged out successfully.");
        window.location.href = "index.php";
    });
};

const apiRequest = async (url, options = {}) => {
    const response = await fetch(url, options);
    const data = await response.json();
    if (!response.ok) {
        const message = data?.error?.message || "Something went wrong";
        throw new Error(message);
    }
    return data;
};

window.addEventListener("load", function () {
    updateNav();
    handleLogout();

  //code corresponding to signup form...
  // --------------------------------------------------------
    var signup_form = document.getElementById("signup-form");
    if (signup_form) {
      signup_form.addEventListener("submit", async function (event) {
        // event.preventDefault();
        event.preventDefault();
        document.getElementById("loading").style.display = 'block';

        const formData = new FormData(signup_form);
        const payload = {
            fullName: formData.get("full_name"),
            phone: formData.get("phone"),
            email: formData.get("email"),
            password: formData.get("password"),
            university: formData.get("college_name"),
            gender: formData.get("gender")
        };

        try {
            await apiRequest(`${API.auth}/auth/register`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    email: payload.email,
                    password: payload.password
                })
            });

            const loginData = await apiRequest(`${API.auth}/auth/login`, {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({
                    email: payload.email,
                    password: payload.password
                })
            });

            const token = loginData.accessToken;

            await apiRequest(`${API.users}/users/me`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Authorization: `Bearer ${token}`
                },
                body: JSON.stringify({
                    fullName: payload.fullName,
                    phone: payload.phone,
                    university: payload.university,
                    bio: payload.gender ? `Gender: ${payload.gender}` : null
                })
            });

            setStoredAuth({
                token,
                user: {
                    email: payload.email,
                    fullName: payload.fullName
                }
            });

            updateNav();
            alert("Account created successfully!");
            window.location.href = "index.php";
        } catch (err) {
            alert(err.message);
        } finally {
            document.getElementById("loading").style.display = 'none';
        }
    });
    }


   //code corresponding to login form...
   // ----------------------------------------------------
   var login_form = document.getElementById("login-form");
   if (login_form) {
     login_form.addEventListener("submit", async function (event) {
       event.preventDefault();
       document.getElementById("loading").style.display = 'block';

       const formData = new FormData(login_form);
       const payload = {
           email: formData.get("email"),
           password: formData.get("password")
       };

       try {
           const loginData = await apiRequest(`${API.auth}/auth/login`, {
               method: "POST",
               headers: { "Content-Type": "application/json" },
               body: JSON.stringify(payload)
           });

           const token = loginData.accessToken;
           const profileData = await apiRequest(`${API.users}/users/me`, {
               method: "GET",
               headers: {
                   Authorization: `Bearer ${token}`
               }
           });

           setStoredAuth({
               token,
               user: {
                   email: loginData.user.email,
                   fullName: profileData.profile.fullName
               }
           });

           updateNav();
           alert("Login successful!");
           window.location.href = "index.php";
       } catch (err) {
           alert(err.message);
       } finally {
           document.getElementById("loading").style.display = 'none';
       }
   });
   }
});


var on_error = function (event) {
    document.getElementById("loading").style.display = 'none';
    // alert('Oops! Something went wrong! (on_error)');
    alert('Connection to server could not be established!');
};
