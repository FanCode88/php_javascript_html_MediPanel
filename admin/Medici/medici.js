document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('formAdaugaMedic');
  const lista = document.getElementById('listaMedici');

  // === Adăugare Medic (Asincron complet - FĂRĂ refresh de pagină) ===
  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const formData = new FormData(form);

    try {
      const res = await fetch('adauga_medic.php', {
        method: 'POST',
        body: formData,
      });

      const data = await res.json();

      if (data.success) {
        const li = document.createElement('li');
        li.setAttribute('data-id', data.id);

        // Generăm HTML-ul potrivit perfect cu structura din PHP/CSS
        li.innerHTML = `
                <div class="info">
                    <strong class="nume">${data.nume}</strong>
                    <span class="specializare" data-id="${data.id_specializare}">${data.specializare}</span>
                </div>
                <span class="descriere">${data.descriere}</span>
                <div class="wrapper">
                    <button class="sterge">Șterge</button>
                    <button class="modifica">Modifică</button>
                </div>
            `;

        lista.appendChild(li);
        form.reset();
      } else {
        alert('Eroare la adăugare: ' + (data.message || 'Necunoscută'));
      }
    } catch (err) {
      console.error('Eroare de rețea:', err);
      alert('Eroare de rețea la adăugare.');
    }
  });

  // === Delegare evenimente: Ștergere și Modificare ===
  lista.addEventListener('click', async (e) => {
    const li = e.target.closest('li');
    if (!li) return;

    const id = li.getAttribute('data-id');

    // --- Ștergere medic ---
    if (e.target.classList.contains('sterge')) {
      if (confirm('Ești sigur că vrei să ștergi acest medic?')) {
        try {
          const res = await fetch(`sterge_medic.php?delete=${id}`);
          const data = await res.json();

          if (data.success) {
            li.remove();
          } else {
            alert('Eroare la ștergere.');
          }
        } catch (err) {
          console.error('Eroare de rețea:', err);
          alert('Eroare de rețea la ștergere.');
        }
      }
    }

    // --- Modificare medic ---
    if (e.target.classList.contains('modifica')) {
      const numeElement = li.querySelector('.nume');
      const descriereElement = li.querySelector('.descriere');

      const numeVechi = numeElement?.textContent.trim() || '';
      const descriereVeche = descriereElement?.textContent.trim() || '';

      const numeNou = prompt('Nume nou:', numeVechi);
      if (numeNou === null) return; // Utilizatorul a apăsat Cancel
      if (numeNou.trim() === '') {
        alert('Numele nu poate fi gol.');
        return;
      }

      const descriereNoua = prompt('Descriere nouă:', descriereVeche) ?? descriereVeche;

      const formData = new FormData();
      formData.append('id', id);
      formData.append('nume', numeNou.trim());
      formData.append('descriere', descriereNoua.trim());

      try {
        const res = await fetch('modifica_medic.php', {
          method: 'POST',
          body: formData,
        });

        const data = await res.json();

        if (data.success) {
          numeElement.textContent = numeNou.trim();
          descriereElement.textContent = descriereNoua.trim();
        } else {
          alert('Eroare la modificare pe server.');
        }
      } catch (err) {
        console.error('Eroare de rețea la modificare:', err);
        alert('Eroare de rețea.');
      }
    }
  });
});
