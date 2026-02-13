using MySql.Data.MySqlClient;

namespace TuProyecto
{
    public class Conexion
    {
        private string conexion = "Server=localhost;Database=cotizaciones;User ID=tu_usuario;Password=tu_contraseña;";

        public MySqlConnection GetConnection()
        {
            return new MySqlConnection(conexion);
        }
    }
}
