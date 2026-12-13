package rs.bestnis.portal;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.boot.test.context.SpringBootTest;
import org.springframework.jdbc.core.simple.JdbcClient;
import org.springframework.test.context.ActiveProfiles;
import org.springframework.test.context.DynamicPropertyRegistry;
import org.springframework.test.context.DynamicPropertySource;

@SpringBootTest(properties = { "PORTAL_DEV_PASSWORD=synthetic-test-password" })
@ActiveProfiles("dev")
public abstract class DatabaseIntegrationTest {
    @Autowired protected JdbcClient jdbc;

    @DynamicPropertySource
    static void database(DynamicPropertyRegistry properties) {
        String url = System.getProperty("portal.test.db.url", "");
        if (url.isBlank()) {
            url = "jdbc:h2:mem:portaltests;MODE=PostgreSQL;DB_CLOSE_DELAY=-1";
        } else if (!url.equals("jdbc:postgresql://127.0.0.1:55432/portal_test")) {
            throw new IllegalArgumentException("PostgreSQL tests require the isolated local portal_test database on port 55432");
        }
        String selectedUrl = url;
        properties.add("spring.datasource.url", () -> selectedUrl);
        properties.add("spring.datasource.username", () -> System.getProperty("portal.test.db.user", "sa"));
        properties.add("spring.datasource.password", () -> System.getProperty("portal.test.db.password",
                System.getenv().getOrDefault("PORTAL_TEST_DB_PASSWORD", "")));
    }

    protected void clearRecords() {
        jdbc.sql("DELETE FROM assembly_agenda_item").update();
        jdbc.sql("DELETE FROM assembly_meeting").update();
        jdbc.sql("DELETE FROM member_account_invitation").update();
        jdbc.sql("DELETE FROM member_account_event").update();
        jdbc.sql("DELETE FROM member_account_link").update();
        jdbc.sql("DELETE FROM hr_voting_event").update();
        jdbc.sql("DELETE FROM hr_voting_entitlement").update();
        jdbc.sql("DELETE FROM organization_event").update();
        jdbc.sql("DELETE FROM department_membership").update();
        jdbc.sql("DELETE FROM organization_mandate").update();
        jdbc.sql("DELETE FROM member_event").update();
        jdbc.sql("DELETE FROM portal_member").update();
        jdbc.sql("DELETE FROM member_registration").update();
        jdbc.sql("DELETE FROM admission_event").update();
        jdbc.sql("DELETE FROM admission").update();
    }
}
