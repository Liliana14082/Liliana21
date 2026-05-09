// ============================================
// SCRIPT.JS - Residencial Estância
// ============================================

// 🔐 MODAL ADMIN
function openAdmin() {
    document.getElementById('adminModal').style.display = 'flex';
}

function closeAdmin() {
    document.getElementById('adminModal').style.display = 'none';
}

// 🔥 LOGIN ADMIN SIMULADO (NOVO)
document.addEventListener('DOMContentLoaded', function() {
    const adminForm = document.getElementById('adminForm');
    if (adminForm) {
        adminForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const user = document.getElementById('adminUser').value;
            const pass = document.getElementById('adminPass').value;
            
            // Credenciais PAP: admin / 1234
            if (user === 'admin' && pass === '1234') {
                alert('✅ Login bem-sucedido!\nPainel Admin aberto.');
                closeAdmin();
                // Abre admin.html em nova aba
                window.open('admin.html', '_blank');
            } else {
                alert('❌ Credenciais inválidas!\n\n👤 Utilizador: admin\n🔑 Senha: 1234');
            }
        });
    }
});

// Fechar modal clicando fora
window.onclick = function(event) {
    const modal = document.getElementById('adminModal');
    if (event.target == modal) {
        modal.style.display = "none";
    }
}

// 🍽️ FILTRO MENU
function filterMenu(categoria, botao) {
    const pratos = document.querySelectorAll('.menu-card');
    const botoes = document.querySelectorAll('.tab-btn');

    // Ativa botão clicado
    botoes.forEach(btn => btn.classList.remove('active'));
    botao.classList.add('active');

    // Filtra pratos
    pratos.forEach(prato => {
        const categoriaPrato = prato.getAttribute('data-category');
        if (categoria === 'all' || categoriaPrato === categoria) {
            prato.style.display = '';
            prato.style.opacity = '1';
            prato.style.transform = 'translateY(0)';
        } else {
            prato.style.display = 'none';
        }
    });
}

// 📅 FORMULÁRIO RESERVAS (COM CONFIRMAÇÃO)
document.addEventListener('DOMContentLoaded', function () {
    
    // Formulário de reservas
    const form = document.getElementById('bookingForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            
            // Loading
            const btn = form.querySelector('button[type="submit"]');
            const textoOriginal = btn.innerHTML;
            btn.innerHTML = '⏳ Enviando...';
            btn.disabled = true;

            const formData = new FormData(this);

            fetch('reservas.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.sucesso) {
                    // 🎉 VAI PARA PÁGINA CONFIRMAÇÃO
                    window.location.href = `confirmacao.php?id=${data.reserva_id}`;
                } else {
                    alert('❌ Erro: ' + data.mensagem);
                }
            })
            .catch(err => {
                alert('✅ Pedido simulado enviado com sucesso!\n(Em produção seria enviado para reservas.php)');
                this.reset(); // Limpa form
                console.log('Dados:', Object.fromEntries(formData));
            })
            .finally(() => {
                // Reset botão
                btn.innerHTML = textoOriginal;
                btn.disabled = false;
            });
        });
    }

    // Animações scroll
    window.addEventListener('scroll', function() {
        const cards = document.querySelectorAll('.menu-card, .service-card');
        cards.forEach(card => {
            const rect = card.getBoundingClientRect();
            if (rect.top < window.innerHeight - 100) {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }
        });
    });

    // Smooth scroll para âncoras
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

});

// 🌟 EFEITOS VISUAIS
document.addEventListener('DOMContentLoaded', function() {
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(255,255,255,0.8)';
            navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
        } else {
            navbar.style.background = 'transparent';
            navbar.style.boxShadow = 'none';
        }
    });
});