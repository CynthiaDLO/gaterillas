/*******************************
 * init.js (helpers + seed + UI auth)
 *******************************/

/** Migración: si antes guardaste en "users", muévelo a "usuarios" */
(function migrateUsersKey(){
  const hasUsuarios = !!localStorage.getItem("usuarios");
  const usersRaw = localStorage.getItem("users");
  if (!hasUsuarios && usersRaw) {
    try {
      const arr = JSON.parse(usersRaw);
      if (Array.isArray(arr)) localStorage.setItem("usuarios", JSON.stringify(arr));
    } catch {}
  }
})();

/* ========= Helpers de storage ========= */
function getUsuarios(){ 
  try { return JSON.parse(localStorage.getItem("usuarios") || "[]"); }
  catch { return []; }
}
function setUsuarios(u){ localStorage.setItem("usuarios", JSON.stringify(u || [])); }

function getProductos(){ 
  try { return JSON.parse(localStorage.getItem("productos") || "[]"); }
  catch { return []; }
}
function setProductos(p){ localStorage.setItem("productos", JSON.stringify(p || [])); }

/* ========= Sesión ========= */
function getCurrentUser(){
  try { return JSON.parse(localStorage.getItem("currentUser") || "null"); }
  catch { return null; }
}
function setCurrentUser(u){ localStorage.setItem("currentUser", JSON.stringify(u || null)); }
function logoutUser(){ localStorage.removeItem("currentUser"); }

/* ========= Seed de datos ========= */
(function ensureAdminUser(){
  const usuarios = getUsuarios();
  if (!usuarios.find(u => (u.correo||"").trim().toLowerCase() === "admin@mail.com")) {
    usuarios.push({
      id: Date.now(),
      nombre: "Admin",
      correo: "admin@mail.com",
      password: "admin123",
      rol: "admin",
      domicilio: ""
    });
    setUsuarios(usuarios);
  }
})();

(function seedProductos(){
  if (!localStorage.getItem("productos")) {
    const productos = [
      { id: 1,   nombre: "Tradicional de salchicha", precio: 45,  stock: 10, categoria: "comida", imagen: "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRaRm7h33MS9J49PND-4TinTUX6BwSiYY6Kng&s" },
      { id: 2,   nombre: "Hot dogs",                 precio: 60,  stock: 10, categoria: "comida", imagen: "https://th.bing.com/th/id/R.f92425fc6ed1701e750c84c9cb800d5b" },
      { id: 3,   nombre: "Tortas",                   precio: 150, stock: 10, categoria: "comida", imagen: "https://upload.wikimedia.org/wikipedia/commons/f/fc/Tortamex.jpg" },
      { id: 4,   nombre: "Sandwich",                 precio: 150, stock: 10, categoria: "comida", imagen: "https://th.bing.com/th/id/OIP.vOkaquI7-b5Gm92Tz6XuQAHaE8" },
      { id: 5,   nombre: "Sincronizada",             precio: 150, stock: 10, categoria: "comida", imagen: "https://tse4.mm.bing.net/th/id/OIP.TR-g0D-lay8Ls20uyafTUQHaHa" },
      { id: 101, nombre: "Coca Cola",                precio: 50,  stock: 10, categoria: "bebida", imagen: "https://us.coca-cola.com/content/dam/nagbrands/us/coke/en/value-collection/coca-cola-1.25-liter-new.png" },
      { id: 102, nombre: "Jugo Natural de Naranja",  precio: 60,  stock: 10, categoria: "bebida", imagen: "https://tse1.mm.bing.net/th/id/OIP.ROmg7H3b1keEeZ8u50dnbgHaHh" },
      { id: 103, nombre: "Agua Natural",             precio: 40,  stock: 10, categoria: "bebida", imagen: "https://tse4.mm.bing.net/th/id/OIP.1beF0DG1-swyjt1UuNbYrAHaHa" }
    ];
    setProductos(productos);
  }
})();

/* ========= UI de autenticación en el navbar ========= */
function findNavContainer() {
  // 1) id explícito
  let nav = document.querySelector("#main-nav");
  if (nav) return nav;

  // 2) primer nav con clases conocidas
  nav = document.querySelector(".gtr-links, .nav-links");
  if (nav) return nav;

  // 3) fallback: el primer <nav> dentro del header actual
  return document.querySelector("header nav, .navbar-ab nav, nav");
}

/**
 * Muestra/oculta elementos del menú según sesión
 * - Oculta "Regístrate" cuando hay sesión
 * - Inserta/Quita el botón de perfil 👤
 * - Muestra/Oculta el carrito 🛒 (#cart-button)
 */
function renderAuthUI() {
  const nav = findNavContainer();
  if (!nav) return;

  const user = getCurrentUser();

  const registerLink = nav.querySelector("#register-link"); // tu enlace a login/registro
  const existingProfile = nav.querySelector("#profile-link");
  const cartButton = nav.querySelector("#cart-button") || document.querySelector("#cart-button");

  if (user) {
    // --- Con sesión ---
    if (registerLink) registerLink.style.display = "none";
    if (cartButton)  cartButton.style.display  = "inline-flex";

    // crea el icono de perfil si no existe
    if (!existingProfile) {
      const a = document.createElement("a");
      a.href = "perfil.html";
      a.id = "profile-link";
      a.className = nav.classList.contains("gtr-links") ? "gtr-prof" : "nav-prof";
      a.setAttribute("aria-label", "Mi perfil");
      a.title = "Mi perfil";
      a.textContent = "👤"; // solo emoji

      // lo insertamos antes del dropdown si existe, o al final
      const dropdown = nav.querySelector(".dropdown");
      nav.insertBefore(a, dropdown || null);
    }
  } else {
    // --- Sin sesión ---
    if (registerLink) registerLink.style.display = "";     // vuelve a mostrar
    if (existingProfile) existingProfile.remove();         // quita emoji
    if (cartButton)  cartButton.style.display = "none";    // oculta carrito
  }

  // Evitar duplicados del perfil si hubo render previo por hot-reload
  const allProfiles = nav.querySelectorAll("#profile-link");
  if (allProfiles.length > 1) {
    for (let i = 1; i < allProfiles.length; i++) allProfiles[i].remove();
  }
}

/* ========= Inicialización ========= */
document.addEventListener("DOMContentLoaded", renderAuthUI);

// Si cambia localStorage en otra pestaña, sincroniza la UI
window.addEventListener("storage", (e) => {
  if (e.key === "currentUser") renderAuthUI();
});

// Exponer global para que otros scripts (p. ej. perfil.js) puedan llamarlo
window.renderAuthUI = renderAuthUI;
window.getCurrentUser = getCurrentUser;
window.setCurrentUser = setCurrentUser;
window.logoutUser = logoutUser;
