function confirmar_eliminar()
{ if(confirm ("¿Esta seguro de que desea eliminar el registro?"))
  {  window.location.href='Eliminar_ingrediente.php?id_ingrediente=';
  }
  else
  { window.location.href='Ingredientes.php';    
  }
}