let totalPrice;
let cart = [];
let activeCat = 'all';


function openCart()  { document.getElementById('drawer').classList.add('open'); document.getElementById('overlay').classList.add('open'); }
function closeCart() { document.getElementById('drawer').classList.remove('open'); document.getElementById('overlay').classList.remove('open'); }

function wish(btn, productId) {
    fetch("api/togglePref.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `togglePref=${encodeURIComponent(productId)}`
    })
    .then(response => response.json())
    .then(data => {
        // Se action == 0 rimuovi, se action == 1 aggiungi
        if(data.action != null) {
            console.log("bottone preferiti schiacciato");
            if(data.action === 0) {
                btn.classList.remove('on');
                btn.textContent = '🤍';
            } else {
                btn.classList.add('on');
                btn.textContent = '❤️';
            }
        }
        toast(data.msg);
    })
    .catch(err => console.error("Errore fetch:", err));
}

function toast(msg) {
    const t = document.getElementById('toast');
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(t._t);
    t._t = setTimeout(() => t.classList.remove('show'), 2500);
}

function changeQuantity(id, action) {
    fetch("api/carrello/changeQuantity.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `prodotto=${encodeURIComponent(id)}&action=${action}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.total) {
            document.getElementById('qty-' + id).textContent = data.quantity;
            document.getElementById('cartCount').textContent = data.count;
            document.getElementById('drawerTotal').textContent = '€ ' + data.total;
            console.log(data.total)

            if(data.magazzino == -1) {
                toast("Errore, qualcosa è andato storto");
                return;
            }

            document.getElementById('magazzino-' + id).textContent = 'Disponibilità: ' + data.magazzino;

            const btn = document.getElementById('btn-prod-' + id);
            if(data.magazzino == 0) {
                btn.value = "Esaurito";
                btn.disabled = true
            } else {
                btn.value = "Aggiungi";
                btn.disabled = false;
            }
        }

        toast(data.msg);
    })
    .catch(err => console.error("Errore fetch:", err))
}
