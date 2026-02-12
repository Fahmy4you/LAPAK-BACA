import './bootstrap';

// Dark Mode Function
const iconMode = document.querySelector(".iconMode");
if(iconMode) {
  const html = document.documentElement;
  
  // Fungsi untuk set tema
  function setTheme(theme) {
    html.setAttribute('data-theme', theme);
    iconMode.classList.toggle('active', theme === 'dark');
  }
  
  // Ambil tema dari localStorage
  const savedTheme = localStorage.getItem('theme');
  
  if (savedTheme) {
    setTheme(savedTheme);
  } else {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    setTheme(prefersDark ? 'dark' : 'light');
  }
  
  // Toggle saat klik
  iconMode.addEventListener("click", () => {
    const currentTheme = html.getAttribute('data-theme') || 'light';
    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
  
    setTheme(newTheme);
    localStorage.setItem('theme', newTheme);
  });
}
