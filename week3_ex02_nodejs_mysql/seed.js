const pool = require('./config/db');

async function seedDatabase() {
  try {
    const products = [
      ['Rooibos Tea', 49.99, 'Beverages'],
      ['Biltong 250g', 119.99, 'Snacks'],
      ['Boerewors 1kg', 139.99, 'Meat'],
      ['Mrs Balls Chutney', 39.99, 'Condiments'],
      ['Rusks Buttermilk', 64.99, 'Bakery']
    ];
    const employees = [
      ['Thabo Mokoena', 'thabo.mokoena@techvibe.co.za', 'Engineering'],
      ['Naledi Dlamini', 'naledi.dlamini@techvibe.co.za', 'Marketing'],
      ['Johan van der Merwe', 'johan.vandermerwe@techvibe.co.za', 'Sales'],
      ['Ayesha Patel', 'ayesha.patel@techvibe.co.za', 'Human Resources'],
      ['Lerato Molefe', 'lerato.molefe@techvibe.co.za', 'Finance']
    ];

    for (const product of products) {
      await pool.execute('INSERT INTO products (name, price, category) VALUES (?, ?, ?)', product);
    }
    for (const employee of employees) {
      await pool.execute('INSERT INTO employees (name, email, department) VALUES (?, ?, ?)', employee);
    }

    console.log('Database seeded successfully.');
  } catch (error) {
    console.error('Unable to seed database:', error.message);
  } finally {
    await pool.end();
  }
}

seedDatabase();
