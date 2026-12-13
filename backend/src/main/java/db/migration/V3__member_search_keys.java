package db.migration;

import java.util.Locale;
import org.flywaydb.core.api.migration.BaseJavaMigration;
import org.flywaydb.core.api.migration.Context;

public class V3__member_search_keys extends BaseJavaMigration {
    @Override
    public void migrate(Context context) throws Exception {
        var connection = context.getConnection();
        try (var statement = connection.createStatement()) {
            statement.execute("ALTER TABLE portal_member ADD search_name VARCHAR(1000) NOT NULL DEFAULT ''");
        }
        try (var query = connection.createStatement();
             var rows = query.executeQuery("SELECT id, first_name, last_name FROM portal_member");
             var update = connection.prepareStatement("UPDATE portal_member SET search_name = ? WHERE id = ?")) {
            while (rows.next()) {
                update.setString(1, (rows.getString("first_name") + " " + rows.getString("last_name"))
                        .toLowerCase(Locale.ROOT));
                update.setObject(2, rows.getObject("id"));
                update.executeUpdate();
            }
        }
    }
}
