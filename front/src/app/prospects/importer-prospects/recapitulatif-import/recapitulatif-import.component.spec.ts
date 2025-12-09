import { ComponentFixture, TestBed } from '@angular/core/testing';

import { RecapitulatifImportComponent } from './recapitulatif-import.component';

describe('RecapitulatifImportComponent', () => {
  let component: RecapitulatifImportComponent;
  let fixture: ComponentFixture<RecapitulatifImportComponent>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [RecapitulatifImportComponent]
    })
    .compileComponents();
    
    fixture = TestBed.createComponent(RecapitulatifImportComponent);
    component = fixture.componentInstance;
    fixture.detectChanges();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
