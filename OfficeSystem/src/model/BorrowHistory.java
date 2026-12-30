package model;

import java.util.Date;

public class BorrowHistory {
    private String recordId;
    private String employeeId;
    private Equipment equipment;
    private Date borrowDate;
    private Date returnDate;

    public BorrowHistory(String recordId, String employeeId, Equipment equipment, 
                        Date borrowDate, Date returnDate) {
        this.recordId = recordId;
        this.employeeId = employeeId;
        this.equipment = equipment;
        this.borrowDate = borrowDate;
        this.returnDate = returnDate;
    }

    public String getRecordId() { return recordId; }
    public String getEmployeeId() { return employeeId; }
    public Equipment getEquipment() { return equipment; }
    public Date getBorrowDate() { return borrowDate; }
    public Date getReturnDate() { return returnDate; }
    public void setReturnDate(Date returnDate) { this.returnDate = returnDate; }
}