const pool = require('../config/db');

async function getAllEmployees() {
  try {
    const [rows] = await pool.execute('SELECT * FROM employees ORDER BY id');
    return rows;
  } catch (error) {
    console.error('Unable to fetch employees:', error.message);
    throw error;
  }
}

async function getEmployeeById(id) {
  try {
    const [rows] = await pool.execute('SELECT * FROM employees WHERE id = ?', [id]);
    return rows[0] || null;
  } catch (error) {
    console.error('Unable to fetch employee:', error.message);
    throw error;
  }
}

async function addEmployee(name, email, department) {
  try {
    const [result] = await pool.execute(
      'INSERT INTO employees (name, email, department) VALUES (?, ?, ?)',
      [name, email, department]
    );
    return result;
  } catch (error) {
    console.error('Unable to add employee:', error.message);
    throw error;
  }
}

async function deleteEmployee(id) {
  try {
    const [result] = await pool.execute('DELETE FROM employees WHERE id = ?', [id]);
    return result;
  } catch (error) {
    console.error('Unable to delete employee:', error.message);
    throw error;
  }
}

module.exports = { getAllEmployees, getEmployeeById, addEmployee, deleteEmployee };
