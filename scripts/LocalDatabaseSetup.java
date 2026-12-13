import java.sql.DriverManager;
import java.util.Set;

class LocalDatabaseSetup {
    public static void main(String[] args) throws Exception {
        String password = System.getenv("PORTAL_LOCAL_DB_PASSWORD");
        if (password == null || password.length() < 16) {
            throw new IllegalArgumentException("Set PORTAL_LOCAL_DB_PASSWORD with at least 16 characters");
        }
        try (var connection = DriverManager.getConnection(
                "jdbc:postgresql://127.0.0.1:55432/postgres", "portal_local", password)) {
            for (String database : Set.of("portal_dev", "portal_test")) {
                boolean exists;
                try (var query = connection.prepareStatement("SELECT 1 FROM pg_database WHERE datname = ?")) {
                    query.setString(1, database);
                    try (var result = query.executeQuery()) { exists = result.next(); }
                }
                if (!exists) {
                    try (var statement = connection.createStatement()) {
                        statement.execute("CREATE DATABASE " + database);
                    }
                }
            }
        }
        System.out.println("Local portal_dev and isolated portal_test databases are available.");
    }
}
