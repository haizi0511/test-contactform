document.querySelectorAll('.detail-btn').forEach(btn => {
  btn.addEventListener('click', function (e) {
    e.preventDefault();

    const gender = this.dataset.gender;
    let genderText = 'その他';

    if (gender === 'male') {
      genderText = '男性';
    } else if (gender === 'female') {
      genderText = '女性';
    }

    document.getElementById('m-id').value = this.dataset.id;
    document.getElementById('m-name').textContent = this.dataset.name;
    document.getElementById('m-gender').textContent = genderText; 
    document.getElementById('m-email').textContent = this.dataset.email;
    document.getElementById('m-tel').textContent = this.dataset.tel;
    document.getElementById('m-address').textContent = this.dataset.address;
    document.getElementById('m-building').textContent = this.dataset.building;
    document.getElementById('m-category').textContent = this.dataset.category;
    document.getElementById('m-detail').textContent = this.dataset.detail;

    document.getElementById('detail-modal').classList.add('is-active');
  });
});

document.querySelector('.modal-close').addEventListener('click', () => {
  document.getElementById('detail-modal').classList.remove('is-active');
});

document.querySelector('.modal-bg').addEventListener('click', () => {
  document.getElementById('detail-modal').classList.remove('is-active');
});
