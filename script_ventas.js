function confirmar_eliminar()
{ if(confirm ("¿Esta seguro de que desea eliminar el registro?"))
  {  window.location.href='Eliminar_ventas.php?id_venta=';
  }
  else
  { window.location.href='Ventas.php';    
  }
}