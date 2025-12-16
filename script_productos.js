function confirmar_eliminar()
{ if(confirm ("¿Esta seguro de que desea eliminar el registro?"))
  {  window.location.href='Eliminar_productos.php?id_producto=';
  }
  else
  { window.location.href='Productos.php';    
  }
}