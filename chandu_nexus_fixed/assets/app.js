'use strict';

const form = document.getElementById('itemForm');
const input = document.getElementById('itemInput');
const message = document.getElementById('formMessage');
const addButton = document.getElementById('addButton');
const body = document.getElementById('inventoryBody');
const countPill = document.querySelector('.count-pill');
const totalNumber = document.querySelector('.stat-card .stat-number');

function showMessage(text, isError = false) {
  message.textContent = text;
  message.className = `message ${isError ? 'error' : 'success'}`;
}

async function sendRequest(payload) {
  const response = await fetch('api/items.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
  });
  const data = await response.json();
  if (!response.ok || !data.success) throw new Error(data.message || 'Request failed.');
  return data;
}

function updateCount(delta) {
  const current = Number((countPill.textContent.match(/\d+/) || ['0'])[0]);
  const next = Math.max(0, current + delta);
  countPill.textContent = `${next} RECORDS`;
  totalNumber.textContent = String(next);
}

function makeCell(className, text) {
  const td = document.createElement('td');
  td.className = className;
  td.textContent = text;
  return td;
}

function addRow(item) {
  document.getElementById('emptyRow')?.remove();
  const tr = document.createElement('tr');
  tr.dataset.id = item.id;
  tr.append(makeCell('id-cell', `#${item.id}`));
  tr.append(makeCell('item-cell', item.item_name));
  tr.append(makeCell('date-cell', item.created_at));
  const action = document.createElement('td');
  action.className = 'text-end';
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'delete-btn';
  button.dataset.delete = item.id;
  button.textContent = 'Delete';
  action.append(button);
  tr.append(action);
  body.prepend(tr);
}

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  const itemName = input.value.trim();
  if (!itemName) return showMessage('Please enter an item name.', true);
  addButton.disabled = true;
  try {
    const data = await sendRequest({ action: 'add', item_name: itemName });
    addRow(data.item);
    updateCount(1);
    input.value = '';
    showMessage(data.message);
    // Reload so the server-rendered chart and latest-entry statistic stay accurate.
    setTimeout(() => window.location.reload(), 700);
  } catch (error) {
    showMessage(error.message, true);
  } finally {
    addButton.disabled = false;
  }
});

body.addEventListener('click', async (event) => {
  const button = event.target.closest('[data-delete]');
  if (!button) return;
  if (!window.confirm('Are you sure you want to delete this item?')) return;
  button.disabled = true;
  try {
    const data = await sendRequest({ action: 'delete', id: Number(button.dataset.delete) });
    button.closest('tr')?.remove();
    updateCount(-1);
    if (!body.querySelector('tr')) {
      const row = document.createElement('tr');
      row.id = 'emptyRow';
      const cell = document.createElement('td');
      cell.colSpan = 4;
      cell.className = 'empty-state';
      cell.textContent = 'No items yet. Add your first item above.';
      row.append(cell);
      body.append(row);
    }
    showMessage(data.message);
    setTimeout(() => window.location.reload(), 700);
  } catch (error) {
    showMessage(error.message, true);
    button.disabled = false;
  }
});

const canvas = document.getElementById('itemsChart');
if (canvas && window.Chart && window.NEXUS_CHART) {
  new Chart(canvas, {
    type: 'line',
    data: {
      labels: window.NEXUS_CHART.labels,
      datasets: [{
        label: 'Items added',
        data: window.NEXUS_CHART.values,
        borderColor: '#a78bfa',
        backgroundColor: 'rgba(167, 139, 250, .14)',
        fill: true,
        tension: .38,
        pointRadius: 4,
        pointBackgroundColor: '#c4b5fd'
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: {
        x: { grid: { display: false }, ticks: { color: '#aaa4bd' } },
        y: { beginAtZero: true, ticks: { precision: 0, color: '#aaa4bd' }, grid: { color: 'rgba(255,255,255,.07)' } }
      }
    }
  });
}
