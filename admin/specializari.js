//Așteaptă ca întreaga pagină HTML să fie complet încărcată înainte de a executa codul JavaScript.
document.addEventListener('DOMContentLoaded', () => {
   const formAdauga = document.getElementById('formAdaugaSpecializare');
   const listaSpecializari = document.getElementById('listaSpecializari');

   // === Adăugare specializare ===
   formAdauga.addEventListener('submit', async (e) => {
      e.preventDefault(); //se oprește comportamentul implicit (reîncărcarea paginii).
      const formData = new FormData(formAdauga);

      try {
         const response = await fetch('adauga_specializare.php', {
            method: 'POST',
            body: formData,
         }); //Se trimite cererea de tip POST către un fișier PHP

         const rezultat = await response.json(); //Se preia răspunsul de la server și se convertește în format JSON.

         if (rezultat.success) {
            const li = document.createElement('li');
            li.setAttribute('data-id', rezultat.id);
            li.innerHTML = `
               <span class="nume">${rezultat.nume}</span>
               <button class="sterge">Șterge</button>
               <button class="modifica">Modifică</button>
            `; //se inserează în listă și se resetează formularul.
            listaSpecializari.appendChild(li);
            formAdauga.reset();
         } else {
            alert('Eroare la adăugare specializare.');
         }
      } catch (err) {
         console.error('Eroare de rețea la adăugare:', err);
         alert('Eroare de rețea.');
      }
   });

   // Ștergere și modificare specializare
   listaSpecializari.addEventListener('click', async (e) => {
      const li = e.target.closest('li');
      if (!li) return;

      const id = li.getAttribute('data-id'); //Se identifică elementul li pe care s-a făcut click și se extrage id-ul asociat specializării.

      // Ștergere
      if (e.target.classList.contains('sterge')) {
         if (confirm('Sigur vrei să ștergi această specializare?')) {
            try {
               const response = await fetch(
                  `sterge_specializare.php?delete=${id}` //se trimite o cerere GET către sterge_specializare.php
               );
               const rezultat = await response.json();

               if (rezultat.success) {
                  li.remove(); //Dacă ștergerea are succes, se elimină elementul li din DOM.
               } else {
                  alert('Eroare la ștergere specializare.');
               }
            } catch (err) {
               console.error('Eroare de rețea la ștergere:', err);
               alert('Eroare de rețea.');
            }
         }
      }

      //Modificare
      if (e.target.classList.contains('modifica')) {
         const numeElement = li.querySelector('.nume');
         const numeVechi = numeElement?.innerText.trim() || ''; //Folosește operatorul de acces opțional (?.) pentru a preveni erori dacă numeElement este null sau undefined

         const numeNou = prompt('Introdu noul nume:', numeVechi); //utilizatorul este întrebat (prin prompt) ce nou nume dorește să introducă.
         if (numeNou === null || numeNou.trim() === '') {
            alert('Numele nu poate fi gol.');
            return;
         }

         const formData = new FormData();
         formData.append('id', id);
         formData.append('nume', numeNou.trim());
         //Se creează un FormData cu id și noul nume pentru a fi trimis spre server.

         try {
            const response = await fetch('modifica_specializare.php', {
               method: 'POST',
               body: formData,
            }); //Se trimite cererea POST către modifica_specializare.php pentru a actualiza numele specializării.

            const rezultat = await response.json();

            if (rezultat.success) {
               numeElement.innerText = numeNou.trim();
            } else {
               alert('Eroare la modificare.');
            }
         } catch (err) {
            console.error('Eroare de rețea la modificare:', err);
            alert('Eroare de rețea.');
         }
      }
   });
});
