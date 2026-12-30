package model;

public abstract class Equipment {
    private String id;
    private String name;
    private boolean isAvailable;
    private String status;

    public Equipment(String id, String name) {
        this.id = id;
        this.name = name;
        this.isAvailable = true;
        this.status = "Available";
    }

    public String getId() { return id; }
    public String getName() { return name; }
    public boolean isAvailable() { return isAvailable; }
    public String getStatus() { return status; }
    public void setStatus(String status) { this.status = status; }
    public void setAvailable(boolean available) { this.isAvailable = available; }
    public abstract String getType();

    @Override
    public String toString() { return id + " - " + name; }
}
