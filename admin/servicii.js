document.addEventListener('DOMContentLoaded', () => {
   const formAdauga = document.getElementById('formAdaugaServiciu');
   const listaServicii = document.getElementById('listaServicii');

   // === Adăugare serviciu ===
   formAdauga.addEventListener('submit', async (e) => {
      e.preventDefault();
      const formData = new FormData(formAdauga);

      try {
         const response = await fetch('adauga_serviciu.php', {
            method: 'POST',
            body: formData,
         });

         const rezultat = await response.json();

         if (rezultat.success) {
            const li = document.createElement('li');
            li.setAttribute('data-id', rezultat.id);
            li.setAttribute('data-specializare', rezultat.specializare);

            li.innerHTML = `
               <div class="container">
                  <strong>${rezultat.nume}</strong>
                  <span class="specializare">${rezultat.specializare}</span>
                  <span class="descriere">${rezultat.descriere}</span>
               </div>
               <div class="wrapper">
                  <button class="sterge">Șterge</button>
                  <button class="modifica">Modifică</button>
               </div>
            `;

            listaServicii.appendChild(li);
            formAdauga.reset();
         } else {
            alert('Eroare la adăugare serviciu.');
         }
      } catch (err) {
         console.error('Eroare de rețea:', err);
         alert('Eroare de rețea la adăugare.');
      }
   });

   // === Ștergere și modificare serviciu ===
   listaServicii.addEventListener('click', async (e) => {
      const li = e.target.closest('li');
      if (!li) return;

      const id = li.getAttribute('data-id');

      // === Ștergere serviciu ===
      if (e.target.classList.contains('sterge')) {
         if (confirm('Sigur vrei să ștergi acest serviciu?')) {
            try {
               const response = await fetch(`sterge_serviciu.php?delete=${id}`);
               const rezultat = await response.json();

               if (rezultat.success) {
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

      // === Modificare serviciu ===
      if (e.target.classList.contains('modifica')) {
         try {
            const strong = li.querySelector('strong');
            const descriereEl = li.querySelector('.descriere');
            const specializare = li.getAttribute('data-specializare') || '';

            const numeVechi = strong?.innerText.trim() || '';
            const descriereVeche = descriereEl?.innerText.trim() || '';

            const numeNou = prompt('Introdu noul nume:', numeVechi);
            if (!numeNou || numeNou.trim() === '') {
               alert('Numele nu poate fi gol.');
               return;
            }

            const descriereNoua =
               prompt('Introdu descriere nouă:', descriereVeche) ||
               descriereVeche;

            const formData = new FormData();
            formData.append('id', id);
            formData.append('nume', numeNou.trim());
            formData.append('descriere', descriereNoua.trim());
            formData.append('specializare', specializare);

            const response = await fetch('modifica_serviciu.php', {
               method: 'POST',
               body: formData,
            });

            const rezultat = await response.json();

            if (rezultat.success) {
               li.setAttribute('data-specializare', rezultat.specializare);
               li.innerHTML = `
                  <div class="container">
                     <strong>${rezultat.nume}</strong>
                     <span class="specializare">${rezultat.specializare}</span>
                     <span class="descriere">${rezultat.descriere}</span>
                  </div>
                  <div class="wrapper">
                     <button class="sterge">Șterge</button>
                     <button class="modifica">Modifică</button>
                  </div>
               `;
            } else {
               alert('Eroare la modificare.');
            }
         } catch (err) {
            console.error('Eroare de rețea:', err);
            alert('Eroare de rețea la modificare.');
         }
      }
   });
});
