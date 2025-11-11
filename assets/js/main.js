
window.toggleNav = function(){
  const nav = document.querySelector('.nav');
  const expandedBtn = document.querySelector('.nav-toggle');
  if(!nav) return;
  const isOpen = nav.style.display === 'flex';
  nav.style.display = isOpen ? 'none' : 'flex';
  expandedBtn.setAttribute('aria-expanded', String(!isOpen));
}

// Basic client-side validation for request form
window.validateRequestForm = function(e){
  const form = e.target;
  const required = form.querySelectorAll('[required]');
  for(const el of required){
    if(!el.value.trim()){
      alert('Please complete all required fields.');
      el.focus();
      e.preventDefault();
      return false;
    }
  }
}
