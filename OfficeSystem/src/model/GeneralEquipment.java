package model;

public class GeneralEquipment extends Equipment {
    private String location;

    public GeneralEquipment(String id, String name) {
        super(id, name);
    }

    @Override
    public String getType() { return "General"; }
    public String getLocation() { return location; }
    public void setLocation(String location) { this.location = location; }
}