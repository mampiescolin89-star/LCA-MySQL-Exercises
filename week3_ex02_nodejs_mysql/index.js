const pool = require('./config/db');
const {
  getAllProducts,
  getProductById,
  addProduct,
  updateProduct,
  deleteProduct
} = require('./models/productModel');
const {
  getAllEmployees,
  getEmployeeById,
  addEmployee,
  deleteEmployee
} = require('./models/employeeModel');

async function runCrudDemo() {
  try {
    console.log('All products:', await getAllProducts());
    console.log('Product with ID 1:', await getProductById(1));

    const addedProduct = await addProduct('Cape Malay Curry Sauce', 54.99, 'Condiments');
    console.log('Added product:', addedProduct);
    console.log('Updated product:', await updateProduct(addedProduct.insertId, 'Cape Malay Curry Sauce', 59.99, 'Condiments'));
    console.log('Deleted product:', await deleteProduct(addedProduct.insertId));

    console.log('All employees:', await getAllEmployees());
    console.log('Employee with ID 1:', await getEmployeeById(1));

    const addedEmployee = await addEmployee('Sipho Ndlovu', 'sipho.ndlovu.demo@techvibe.co.za', 'Support');
    console.log('Added employee:', addedEmployee);
    console.log('Deleted employee:', await deleteEmployee(addedEmployee.insertId));
  } catch (error) {
    console.error('CRUD demo failed:', error.message);
  } finally {
    await pool.end();
  }
}

runCrudDemo();
