package model;

public class ComputerEquipment extends Equipment {
    private static final double DEPOSIT_AMOUNT = 50.0;
    private boolean depositPaid;

    public ComputerEquipment(String id, String name) {
        super(id, name);
        this.depositPaid = false;
    }

    @Override
    public String getType() { return "Computer"; }
    public double getDepositAmount() { return DEPOSIT_AMOUNT; }
    public boolean isDepositPaid() { return depositPaid; }
    public void setDepositPaid(boolean paid) { this.depositPaid = paid; }
}
