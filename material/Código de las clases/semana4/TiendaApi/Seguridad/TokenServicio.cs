using System.Security.Claims;
using System.Text;
using Microsoft.IdentityModel.JsonWebTokens;
using Microsoft.IdentityModel.Tokens;
using TiendaApi.Modelos;

namespace TiendaApi.Seguridad;

// Crea los JWT que entrega POST /api/login.
public class TokenServicio
{
    private readonly IConfiguration _cfg;

    public TokenServicio(IConfiguration cfg)
    {
        _cfg = cfg;
    }

    // La misma llave firma el token (aquí) y lo valida (en Program.cs).
    public static SymmetricSecurityKey Llave(IConfiguration cfg)
    {
        string clave = cfg["Jwt:Clave"] ?? "";
        if (clave.Length < 32)
        {
            throw new InvalidOperationException(
                "Falta la clave del JWT (32 caracteres o más). En desarrollo use: " +
                "dotnet user-secrets set \"Jwt:Clave\" \"<clave larga y aleatoria>\"");
        }
        return new SymmetricSecurityKey(Encoding.UTF8.GetBytes(clave));
    }

    public (string Token, DateTime Vence) Crear(Usuario u)
    {
        DateTime vence = DateTime.UtcNow.AddHours(2);
        var descriptor = new SecurityTokenDescriptor
        {
            Issuer = _cfg["Jwt:Emisor"],
            Audience = _cfg["Jwt:Audiencia"],
            Subject = new ClaimsIdentity(
            [
                new Claim("sub", u.Id.ToString()),
                new Claim("name", u.NombreUsuario),
                new Claim("role", u.Rol),
            ]),
            Expires = vence,
            SigningCredentials = new SigningCredentials(Llave(_cfg), SecurityAlgorithms.HmacSha256),
        };
        return (new JsonWebTokenHandler().CreateToken(descriptor), vence);
    }
}
