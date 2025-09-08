//Așteaptă ca întreaga pagină HTML să fie complet încărcată înainte de a executa codul JavaScript.
document.addEventListener('DOMContentLoaded', () => {
   const form = document.getElementById('formAdaugaMedic');
   const lista = document.getElementById('listaMedici');

   // Adaugă medic
   form.addEventListener('submit', async (e) => {
      e.preventDefault(); //se oprește comportamentul implicit (reîncărcarea paginii).

      const formData = new FormData(form);

      try {
         const res = await fetch('adauga_medic.php', {
            method: 'POST',
            body: formData,
         }); ////Se trimite cererea de tip POST către un fișier PHP

         const data = await res.json(); //Se preia răspunsul de la server și se convertește în format JSON.

         if (data.success) {
            location.reload();
         } else {
            alert('Eroare la adăugare.');
         }
      } catch (err) {
         console.error('Eroare de rețea:', err);
         alert('Eroare de rețea.');
      }
   });

   // Delegare: ștergere și modificare
   lista.addEventListener('click', async (e) => {
      const li = e.target.closest('li');
      if (!li) return;

      const id = li.getAttribute('data-id'); //Se identifică elementul li pe care s-a făcut click și se extrage id-ul asociat specializării.

      // Ștergere medic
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
               alert('Eroare de rețea.');
            }
         }
      }

      // Modificare medic
      if (e.target.classList.contains('modifica')) {
         const numeElement = li.querySelector('.nume');
         const descriereElement = li.querySelector('.descriere');

         const numeVechi = numeElement?.textContent.trim() || '';
         const descriereVeche = descriereElement?.textContent.trim() || '';

         const numeNou = prompt('Nume nou:', numeVechi) || numeVechi;
         const descriereNoua =
            prompt('Descriere nouă:', descriereVeche) || descriereVeche; //în cazul în care utilizatorul nu completează nimic sau anulează promptul, scriptul va păstra valoarea veche, astfel încât datele să nu fie suprascrise cu „nimic”.

         const formData = new FormData();
         formData.append('id', id); //identificatorul specializării care urmează să fie modificată.
         formData.append('nume', numeNou);
         formData.append('descriere', descriereNoua);

         try {
            const res = await fetch('modifica_medic.php', {
               method: 'POST',
               body: formData,
            }); //Se trimite cererea de tip POST către un fișier PHP

            const data = await res.json();

            if (data.success) {
               numeElement.textContent = numeNou;
               descriereElement.textContent = descriereNoua;
            } else {
               alert('Eroare la modificare.');
            }
         } catch (err) {
            console.error('Eroare de rețea:', err);
            alert('Eroare de rețea.');
         }
      }
   });
});
