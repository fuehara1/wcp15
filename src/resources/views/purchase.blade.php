ScarabQueue.push(['setEmail', 'visitor@test-mail.com']);
ScarabQueue.push(['cart', []]);

// Passing on order details. The price values passed on here serve as the basis of our revenue and revenue contribution reports.
ScarabQueue.push(['purchase', {
    orderId: '231213',
    items: [
      {item: 'item_1', price: 19.9, quantity: 1},
      {item: 'item_2', price: 29.7, quantity: 3}
    ]
}]);

// Firing the ScarabQueue. Should be the last call on the page, called only once.
ScarabQueue.push(['go']);
