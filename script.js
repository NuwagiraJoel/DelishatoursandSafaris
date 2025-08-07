const users = JSON.parse(localStorage.getItem("users") || "[]");
const pendingAdmins = JSON.parse(localStorage.getItem("pendingAdmins") || "[]");

// Login logic
document.getElementById("loginForm")?.addEventListener("submit", (e) => {
  e.preventDefault();
  const email = loginEmail.value;
  const password = loginPassword.value;
  const role = loginRole.value;

  const found = users.find(u => u.email === email && u.password === password && u.role === role);
  if (found) {
    localStorage.setItem("loggedInUser", JSON.stringify(found));
    window.location.href = "dashboard.html";
  } else {
    alert("Invalid credentials or admin not approved.");
  }
});

// Signup logic
document.getElementById("signupForm")?.addEventListener("submit", (e) => {
  e.preventDefault();
  const name = signupName.value;
  const email = signupEmail.value;
  const password = signupPassword.value;
  const role = signupRole.value;

  if (role === "admin") {
    pendingAdmins.push({ name, email, password, role });
    localStorage.setItem("pendingAdmins", JSON.stringify(pendingAdmins));
    alert("Admin signup submitted. Awaiting approval.");
  } else {
    users.push({ name, email, password, role });
    localStorage.setItem("users", JSON.stringify(users));
    alert("User registered!");
    window.location.href = "index.html";
  }
});
