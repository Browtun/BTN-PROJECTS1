package model;
import java.util.*;

public class BorrowRecord {
    private String recordId;
    private String employeeId;
    private Date borrowDate;
    private List<Equipment> borrowedItems;
    private Map<String, Date> returnDates;

    public BorrowRecord(String recordId, String employeeId) {
        this.recordId = recordId;
        this.employeeId = employeeId;
        this.borrowDate = new Date();
        this.borrowedItems = new ArrayList<>();
        this.returnDates = new HashMap<>();
    }

    public void addItem(Equipment equipment) {
        borrowedItems.add(equipment);
        equipment.setAvailable(false);
        equipment.setStatus("Borrowed");
    }

    public void returnItem(Equipment equipment) {
        if (borrowedItems.contains(equipment)) {
            returnDates.put(equipment.getId(), new Date());
            equipment.setAvailable(true);
            equipment.setStatus("Available");
        }
    }

    public String getRecordId() { return recordId; }
    public String getEmployeeId() { return employeeId; }
    public Date getBorrowDate() { return borrowDate; }
    public List<Equipment> getBorrowedItems() { return borrowedItems; }
    public Map<String, Date> getReturnDates() { return returnDates; }
}