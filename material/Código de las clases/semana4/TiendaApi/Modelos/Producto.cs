namespace TiendaApi.Modelos;

// Lo que el servicio devuelve: un producto con el nombre de su categoría.
public record Producto(
    int Id,
    string Codigo,
    string Nombre,
    int CategoriaId,
    string Categoria,
    int? ProveedorId,
    decimal Precio,
    int Stock,
    DateOnly? Vence);

// Lo que el servicio recibe al crear o modificar un producto.
// El stock solo se usa al crear: después cambia con los movimientos de inventario.
public record ProductoEntrada(
    string? Codigo,
    string? Nombre,
    int CategoriaId,
    int? ProveedorId,
    decimal Precio,
    int Stock,
    DateOnly? Vence)
{
    public Dictionary<string, string[]> Validar()
    {
        var errores = new Dictionary<string, string[]>();
        if (string.IsNullOrWhiteSpace(Codigo) || Codigo.Trim().Length > 20)
            errores["codigo"] = ["Escriba el código (hasta 20 caracteres)."];
        if (string.IsNullOrWhiteSpace(Nombre) || Nombre.Trim().Length > 100)
            errores["nombre"] = ["Escriba el nombre (hasta 100 caracteres)."];
        if (CategoriaId <= 0)
            errores["categoriaId"] = ["Elija una categoría."];
        if (Precio <= 0 || Precio > 99_999_999m)
            errores["precio"] = ["El precio debe ser mayor que cero."];
        if (Stock < 0)
            errores["stock"] = ["El stock no puede ser negativo."];
        return errores;
    }
}

public record Categoria(int Id, string Nombre);
