const pool = require('../config/db');

async function getAllProducts() {
  try {
    const [rows] = await pool.execute('SELECT * FROM products ORDER BY id');
    return rows;
  } catch (error) {
    console.error('Unable to fetch products:', error.message);
    throw error;
  }
}

async function getProductById(id) {
  try {
    const [rows] = await pool.execute('SELECT * FROM products WHERE id = ?', [id]);
    return rows[0] || null;
  } catch (error) {
    console.error('Unable to fetch product:', error.message);
    throw error;
  }
}

async function addProduct(name, price, category) {
  try {
    const [result] = await pool.execute(
      'INSERT INTO products (name, price, category) VALUES (?, ?, ?)',
      [name, price, category]
    );
    return result;
  } catch (error) {
    console.error('Unable to add product:', error.message);
    throw error;
  }
}

async function updateProduct(id, name, price, category) {
  try {
    const [result] = await pool.execute(
      'UPDATE products SET name = ?, price = ?, category = ? WHERE id = ?',
      [name, price, category, id]
    );
    return result;
  } catch (error) {
    console.error('Unable to update product:', error.message);
    throw error;
  }
}

async function deleteProduct(id) {
  try {
    const [result] = await pool.execute('DELETE FROM products WHERE id = ?', [id]);
    return result;
  } catch (error) {
    console.error('Unable to delete product:', error.message);
    throw error;
  }
}

module.exports = { getAllProducts, getProductById, addProduct, updateProduct, deleteProduct };
