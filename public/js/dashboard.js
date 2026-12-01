console.log('dashboard.jsを読み込みました');


const tbody = document.getElementById('stock-alert-body');
const button = document.getElementById('refresh-stock-alerts');
button.addEventListener('click', loadStockAlerts);

function loadStockAlerts() {
    fetch('/api/items?low_stock=1')
      .then(response => response.json())
      .then(data => {
        tbody.replaceChildren();
         if (data.data.length === 0) {
          const row = document.createElement('tr');
          const messageCell = document.createElement('td');
          messageCell.colSpan = 6;
          messageCell.textContent = '在庫アラートはありません';
          row.append(messageCell);
          tbody.append(row);
        }

        data.data.forEach(item => {
          const row = document.createElement('tr');
          const codeCell = document.createElement('td');
          codeCell.textContent = item.item_code;
          row.append(codeCell);

          const nameCell = document.createElement('td');
          nameCell.textContent = item.name;
          row.append(nameCell);

          const categoryCell = document.createElement('td');
          categoryCell.textContent = item.category;
          row.append(categoryCell);

          const stockCell = document.createElement('td');
          stockCell.textContent = item.stock;
          stockCell.classList.add('text-end');
          row.append(stockCell);

          const reorderPointCell = document.createElement('td');
          reorderPointCell.textContent = item.reorder_point;
          reorderPointCell.classList.add('text-end');
          row.append(reorderPointCell);

          const alertCell = document.createElement('td');
          const badge = document.createElement('span');
          badge.classList.add('alert-badge');
          if (item.is_low_stock === true) {
            alertCell.append(badge);
            badge.textContent = '要発注';
          }
          row.append(alertCell);


          tbody.append(row);
        });
    });
}

loadStockAlerts();
