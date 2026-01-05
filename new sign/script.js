const container = document.getElementById('auth');
const box = document.getElementById('formBox');
const toSignin = document.getElementById('toSignin');
const toRegister = document.getElementById('toRegister');

function switchMode(mode){
  box.dataset.mode = mode;
  container.classList.remove('active');
  void container.offsetWidth; // reflow để reset animation
  container.classList.add('active');
}

toSignin?.addEventListener('click', e => { 
  e.preventDefault(); 
  switchMode('signin'); 
});

toRegister?.addEventListener('click', e => { 
  e.preventDefault(); 
  switchMode('register'); 
});

// animation lúc khởi động
requestAnimationFrame(()=>container.classList.add('active'));
